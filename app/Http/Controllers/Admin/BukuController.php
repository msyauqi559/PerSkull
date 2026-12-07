<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\BukuRequest;
use App\Models\Buku;
use App\Models\KategoriBuku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class BukuController extends Controller
{
    public function index(Request $request)
    {
        $query = Buku::with(['kategoribuku'])
            ->withCount(['peminjaman as pinjaman_terpakai_count' => function ($q) {
                $q->whereIn('StatusPeminjaman', ['Menunggu', 'Dipinjam']);
            }]);

        if ($request->filled('q')) {
            $q = mb_substr(trim((string) $request->q), 0, 100);
            $escaped = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $q);
            $query->where(function ($w) use ($escaped) {
                $w->where('Judul', 'LIKE', "%{$escaped}%")
                  ->orWhere('Penulis', 'LIKE', "%{$escaped}%")
                  ->orWhere('Penerbit', 'LIKE', "%{$escaped}%");
            });
        }

        if ($request->filled('kategori')) {
            $kategoriId = (int) $request->kategori;
            $query->whereHas('kategoribuku', function ($k) use ($kategoriId) {
                $k->where('kategoribuku.KategoriID', $kategoriId);
            });
        }

        $bukuList = $query->orderBy('BukuID', 'desc')->paginate(10)->withQueryString();
        $kategoriList = KategoriBuku::orderBy('NamaKategori')->get();
        $bukuBerkover = Buku::whereNotNull('Cover')
            ->where('Cover', '!=', '')
            ->orderBy('Judul')
            ->get(['BukuID', 'Judul', 'Cover']);
        $selectedHeroIds = $this->getSelectedHeroIds();

        return view('admin.buku.index', compact('bukuList', 'kategoriList', 'bukuBerkover', 'selectedHeroIds'));
    }

    /**
     * Menyimpan maksimal 4 buku ber-sampul untuk ditampilkan di tumpukan hero beranda.
     */
    public function simpanSampulBeranda(Request $request)
    {
        $validated = $request->validate([
            'hero_books' => ['nullable', 'array', 'max:4'],
            'hero_books.*' => ['integer', 'exists:buku,BukuID'],
        ], [
            'hero_books.max' => 'Maksimal hanya 4 sampul buku yang dapat dipilih untuk hero beranda.',
            'hero_books.*.exists' => 'Salah satu buku yang dipilih tidak ditemukan.',
        ]);

        $ids = array_values(array_unique(array_map('intval', $validated['hero_books'] ?? [])));

        if (!empty($ids)) {
            $validIds = Buku::whereIn('BukuID', $ids)
                ->whereNotNull('Cover')
                ->where('Cover', '!=', '')
                ->pluck('BukuID')
                ->map(fn ($id) => (int) $id)
                ->all();

            $ids = array_values(array_intersect($ids, $validIds));
        }

        $path = storage_path('app/landing_covers.json');
        if (empty($ids)) {
            if (File::exists($path)) {
                File::delete($path);
            }
            return redirect()->route('admin.buku.index')
                ->with('success', 'Pengaturan sampul hero beranda dikembalikan ke otomatis (4 buku terbaru bersampul).');
        }

        if (!File::exists(dirname($path))) {
            File::makeDirectory(dirname($path), 0755, true);
        }
        File::put($path, json_encode(array_slice($ids, 0, 4)));

        return redirect()->route('admin.buku.index')
            ->with('success', 'Pilihan ' . count($ids) . ' sampul buku untuk hero beranda berhasil disimpan.');
    }

    private function getSelectedHeroIds(): array
    {
        $path = storage_path('app/landing_covers.json');
        if (!File::exists($path)) {
            return [];
        }
        $decoded = json_decode(File::get($path), true);
        return is_array($decoded) ? array_map('intval', $decoded) : [];
    }

    public function create()
    {
        $kategoriList = KategoriBuku::orderBy('NamaKategori')->get();
        return view('admin.buku.create', compact('kategoriList'));
    }

    public function store(BukuRequest $request)
    {
        $coverPath = null;
        if ($request->hasFile('Cover')) {
            $file = $request->file('Cover');
            $fileName = 'cover_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $destinationPath = public_path('covers');
            if (!File::exists($destinationPath)) {
                File::makeDirectory($destinationPath, 0755, true);
            }
            $file->move($destinationPath, $fileName);
            $coverPath = 'covers/' . $fileName;
        }

        $buku = Buku::create([
            'Judul' => $request->Judul,
            'Penulis' => $request->Penulis,
            'Penerbit' => $request->Penerbit,
            'TahunTerbit' => $request->TahunTerbit,
            'Stok' => (int) $request->Stok,
            'Sinopsis' => $request->Sinopsis,
            'Cover' => $coverPath,
        ]);

        // Sinkronisasi kategori many-to-many
        $buku->kategoribuku()->sync($request->kategori);

        return redirect()->route('admin.buku.index')
            ->with('success', 'Buku "' . $buku->Judul . '" berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $buku = Buku::with('kategoribuku')->findOrFail($id);
        $kategoriList = KategoriBuku::orderBy('NamaKategori')->get();
        $selectedKategori = $buku->kategoribuku->pluck('KategoriID')->toArray();

        return view('admin.buku.edit', compact('buku', 'kategoriList', 'selectedKategori'));
    }

    public function update(BukuRequest $request, int $id)
    {
        $buku = Buku::findOrFail($id);
        $coverPath = $buku->Cover;

        if ($request->hasFile('Cover')) {
            // Hapus file cover lama jika ada
            if ($coverPath && File::exists(public_path($coverPath))) {
                File::delete(public_path($coverPath));
            }

            $file = $request->file('Cover');
            $fileName = 'cover_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $destinationPath = public_path('covers');
            if (!File::exists($destinationPath)) {
                File::makeDirectory($destinationPath, 0755, true);
            }
            $file->move($destinationPath, $fileName);
            $coverPath = 'covers/' . $fileName;
        }

        $buku->update([
            'Judul' => $request->Judul,
            'Penulis' => $request->Penulis,
            'Penerbit' => $request->Penerbit,
            'TahunTerbit' => $request->TahunTerbit,
            'Stok' => (int) $request->Stok,
            'Sinopsis' => $request->Sinopsis,
            'Cover' => $coverPath,
        ]);

        $buku->kategoribuku()->sync($request->kategori);

        return redirect()->route('admin.buku.index')
            ->with('success', 'Data buku "' . $buku->Judul . '" berhasil diperbarui.');
    }

    public function destroy(int $id)
    {
        $buku = Buku::findOrFail($id);

        // Aturan: Buku yang punya riwayat peminjaman tidak boleh dihapus
        if ($buku->peminjaman()->exists()) {
            return back()->with('error', 'Buku "' . $buku->Judul . '" tidak dapat dihapus karena memiliki riwayat peminjaman di sistem.');
        }

        // Hapus file cover jika ada
        if ($buku->Cover && File::exists(public_path($buku->Cover))) {
            File::delete(public_path($buku->Cover));
        }

        // Lepas relasi kategori dan ulasan/koleksi terkait
        $buku->kategoribuku()->detach();
        $buku->ulasanbuku()->delete();
        $buku->koleksipribadi()->delete();
        $buku->delete();

        return redirect()->route('admin.buku.index')
            ->with('success', 'Buku berhasil dihapus dari sistem.');
    }
}

