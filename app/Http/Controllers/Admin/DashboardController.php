<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Data Ringkasan
        $totalBuku = Buku::count();
        $totalAnggota = User::where('role', 'peminjam')->count();

        $pinjamanAktifSemua = Peminjaman::where('StatusPeminjaman', 'Dipinjam')->get();
        $totalSedangDipinjam = $pinjamanAktifSemua->count();
        $totalMenunggu = Peminjaman::where('StatusPeminjaman', 'Menunggu')->count();
        $totalTerlambat = $pinjamanAktifSemua->filter(fn($p) => $p->is_terlambat)->count();

        // 2. Transaksi Terbaru (6 data)
        $transaksiTerbaru = Peminjaman::with(['user', 'buku'])
            ->orderBy('PeminjamanID', 'desc')
            ->limit(6)
            ->get();

        // 3. Buku Paling Sering Dipinjam (minimal 1 peminjaman, maksimal 5 data)
        $bukuPopuler = Buku::with('kategoribuku')
            ->has('peminjaman')
            ->withCount('peminjaman')
            ->orderByDesc('peminjaman_count')
            ->orderBy('Judul', 'asc')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalBuku',
            'totalAnggota',
            'totalSedangDipinjam',
            'totalMenunggu',
            'totalTerlambat',
            'transaksiTerbaru',
            'bukuPopuler'
        ));
    }
}

