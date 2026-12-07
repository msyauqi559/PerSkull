<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\KategoriBuku;
use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class BerandaController extends Controller
{
    public function index(Request $request)
    {
        // 1. Statistik riil dari database
        $totalBuku = Buku::count();
        $totalAnggota = User::where('role', 'peminjam')->count();
        $totalPeminjaman = Peminjaman::whereIn('StatusPeminjaman', ['Dipinjam', 'Dikembalikan'])->count();
        $jumlahTersediaHero = Buku::whereRaw('Stok > (SELECT COUNT(*) FROM peminjaman WHERE peminjaman.BukuID = buku.BukuID AND StatusPeminjaman IN ("Menunggu", "Dipinjam"))')->count();

        // 2. Kategori buku beserta jumlah bukunya (withCount)
        $kategoriList = KategoriBuku::withCount('buku')
            ->orderBy('NamaKategori')
            ->get();

        // 3. Buku paling sering dipinjam untuk chip di bawah search bar (count > 0, limit 4)
        $bukuPopulerChips = Buku::has('peminjaman')
            ->withCount('peminjaman')
            ->orderByDesc('peminjaman_count')
            ->limit(4)
            ->get(['BukuID', 'Judul']);

        // 4. 8 buku terbaru dengan withCount pinjaman terpakai (tanpa N+1)
        $countTerpakai = ['peminjaman as pinjaman_terpakai_count' => function ($q) {
            $q->whereIn('StatusPeminjaman', ['Menunggu', 'Dipinjam']);
        }];

        $bukuTerbaru = Buku::with('kategoribuku')
            ->withCount($countTerpakai)
            ->orderBy('BukuID', 'desc')
            ->limit(8)
            ->get();

        // 5. 4 buku untuk showcase hero stack (utamakan pilihan admin di storage/app/landing_covers.json)
        $selectedIds = $this->getSelectedHeroBookIds();
        $bukuHero = collect();

        if (!empty($selectedIds)) {
            $selectedBooks = Buku::with('kategoribuku')
                ->withCount($countTerpakai)
                ->whereIn('BukuID', $selectedIds)
                ->get()
                ->keyBy('BukuID');

            foreach ($selectedIds as $id) {
                if (isset($selectedBooks[$id])) {
                    $bukuHero->push($selectedBooks[$id]);
                }
            }
        }

        if ($bukuHero->count() < 4) {
            $excludeIds = $bukuHero->pluck('BukuID')->all();
            $fallbackBooks = Buku::with('kategoribuku')
                ->withCount($countTerpakai)
                ->when(!empty($excludeIds), fn ($q) => $q->whereNotIn('BukuID', $excludeIds))
                ->orderByRaw('CASE WHEN Cover IS NOT NULL AND Cover != "" THEN 0 ELSE 1 END')
                ->orderBy('BukuID', 'desc')
                ->limit(4 - $bukuHero->count())
                ->get();

            $bukuHero = $bukuHero->concat($fallbackBooks);
        }

        return view('public.beranda', compact(
            'totalBuku',
            'totalAnggota',
            'totalPeminjaman',
            'jumlahTersediaHero',
            'kategoriList',
            'bukuPopulerChips',
            'bukuTerbaru',
            'bukuHero'
        ));
    }

    /**
     * Membaca daftar ID buku pilihan admin untuk tumpukan sampul hero landing page.
     */
    private function getSelectedHeroBookIds(): array
    {
        $path = storage_path('app/landing_covers.json');
        if (!File::exists($path)) {
            return [];
        }

        $decoded = json_decode(File::get($path), true);
        if (!is_array($decoded)) {
            return [];
        }

        return array_slice(array_values(array_unique(array_map('intval', $decoded))), 0, 4);
    }
}
