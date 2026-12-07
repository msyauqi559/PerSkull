<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\KategoriBuku;
use App\Services\PeminjamanService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KatalogController extends Controller
{
    protected PeminjamanService $peminjamanService;

    public function __construct(PeminjamanService $peminjamanService)
    {
        $this->peminjamanService = $peminjamanService;
    }

    public function index(Request $request)
    {
        $query = Buku::with('kategoribuku')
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

        if ($request->boolean('hanya_tersedia')) {
            $query->whereRaw('Stok > (SELECT COUNT(*) FROM peminjaman WHERE peminjaman.BukuID = buku.BukuID AND StatusPeminjaman IN ("Menunggu", "Dipinjam"))');
        }

        $bukuList = $query->orderBy('BukuID', 'desc')->paginate(12)->withQueryString();
        $kategoriList = KategoriBuku::orderBy('NamaKategori')->get();
        $kategoriChips = KategoriBuku::withCount('buku')
            ->having('buku_count', '>', 0)
            ->orderByDesc('buku_count')
            ->orderBy('NamaKategori')
            ->limit(6)
            ->get();

        return view('public.katalog', compact('bukuList', 'kategoriList', 'kategoriChips'));
    }

    public function show(int $id)
    {
        $buku = Buku::with(['kategoribuku', 'ulasanbuku.user'])
            ->withCount([
                'peminjaman',
                'peminjaman as pinjaman_terpakai_count' => function ($q) {
                    $q->whereIn('StatusPeminjaman', ['Menunggu', 'Dipinjam']);
                },
            ])
            ->withAvg('ulasanbuku', 'Rating')
            ->findOrFail($id);

        $sudahDiKoleksi = false;
        $pernahPinjam = false;
        $sudahBeriUlasan = false;
        $sudahDiajukanAtauDipinjam = false;
        $jumlahBerjalan = 0;
        $punyaTerlambat = false;

        if (Auth::check() && Auth::user()->isPeminjam()) {
            $user = Auth::user();
            $sudahDiKoleksi = $user->koleksipribadi()->where('BukuID', $id)->exists();
            $pernahPinjam = $user->peminjaman()->where('BukuID', $id)->exists();
            $sudahBeriUlasan = $user->ulasanbuku()->where('BukuID', $id)->exists();
            $sudahDiajukanAtauDipinjam = $user->pinjamanBerjalan()->where('BukuID', $id)->exists();
            $jumlahBerjalan = $user->pinjamanBerjalan()->count();
            $punyaTerlambat = $user->hasPinjamanTerlambat();
        }

        return view('public.detail', compact(
            'buku',
            'sudahDiKoleksi',
            'pernahPinjam',
            'sudahBeriUlasan',
            'sudahDiajukanAtauDipinjam',
            'jumlahBerjalan',
            'punyaTerlambat'
        ));
    }

    public function pinjam(Request $request, int $id)
    {
        if (!Auth::check()) {
            session([
                'pinjam_buku_id' => $id,
                'pinjam_tgl_mulai' => $request->input('TanggalPeminjaman'),
                'pinjam_tgl_selesai' => $request->input('TanggalPengembalian'),
            ]);
            return redirect()->route('login')
                ->with('info', 'Silakan masuk terlebih dahulu untuk mengajukan peminjaman buku ini.');
        }

        if (Auth::user()->isAdmin()) {
            return back()->with('error', 'Akun admin tidak diperkenankan meminjam buku. Peminjaman hanya untuk akun siswa/peminjam.');
        }

        $tglPinjam = $request->input('TanggalPeminjaman');
        $tglKembali = $request->input('TanggalPengembalian');

        $hasil = $this->peminjamanService->ajukanPinjam(Auth::user(), $id, $tglPinjam, $tglKembali);

        if ($hasil['status']) {
            return redirect()->route('peminjam.pengajuan')->with('success', $hasil['pesan']);
        }

        return back()->withInput()->with('error', $hasil['pesan']);
    }
}
