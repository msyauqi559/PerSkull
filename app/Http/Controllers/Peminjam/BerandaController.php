<?php

namespace App\Http\Controllers\Peminjam;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use Illuminate\Support\Facades\Auth;

class BerandaController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $pinjamanAktif = $user->pinjamanAktif()
            ->with('buku')
            ->orderBy('TanggalPeminjaman', 'desc')
            ->get();

        $jumlahMenunggu = $user->pinjamanMenunggu()->count();
        $jumlahTerlambat = $pinjamanAktif->filter(fn($p) => $p->is_terlambat)->count();
        $totalPinjamSemua = $user->peminjaman()->count();
        $totalKoleksi = $user->koleksipribadi()->count();

        $rekomendasiBuku = Buku::with('kategoribuku')
            ->withCount(['peminjaman as pinjaman_terpakai_count' => function ($q) {
                $q->whereIn('StatusPeminjaman', ['Menunggu', 'Dipinjam']);
            }])
            ->orderBy('BukuID', 'desc')
            ->limit(4)
            ->get();

        return view('peminjam.beranda', compact(
            'pinjamanAktif',
            'jumlahMenunggu',
            'jumlahTerlambat',
            'totalPinjamSemua',
            'totalKoleksi',
            'rekomendasiBuku'
        ));
    }
}
