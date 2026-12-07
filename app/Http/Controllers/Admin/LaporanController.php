<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $jenis = $request->get('jenis', 'peminjaman');
        $tglMulai = $request->get('tgl_mulai', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $tglSelesai = $request->get('tgl_selesai', Carbon::now()->format('Y-m-d'));

        $dataLaporan = $this->ambilDataLaporan($jenis, $tglMulai, $tglSelesai);

        return view('admin.laporan.index', compact('jenis', 'tglMulai', 'tglSelesai', 'dataLaporan'));
    }

    public function cetak(Request $request)
    {
        $jenis = $request->get('jenis', 'peminjaman');
        $tglMulai = $request->get('tgl_mulai', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $tglSelesai = $request->get('tgl_selesai', Carbon::now()->format('Y-m-d'));

        $dataLaporan = $this->ambilDataLaporan($jenis, $tglMulai, $tglSelesai);
        $admin = Auth::user();
        $tanggalCetak = Carbon::now()->translatedFormat('d F Y');

        return view('admin.laporan.cetak', compact(
            'jenis',
            'tglMulai',
            'tglSelesai',
            'dataLaporan',
            'admin',
            'tanggalCetak'
        ));
    }

    private function ambilDataLaporan(string $jenis, string $tglMulai, string $tglSelesai)
    {
        switch ($jenis) {
            case 'pengembalian':
                return Peminjaman::with(['user', 'buku'])
                    ->where('StatusPeminjaman', 'Dikembalikan')
                    ->whereBetween('TanggalPengembalian', [$tglMulai, $tglSelesai])
                    ->orderBy('TanggalPengembalian', 'desc')
                    ->get();

            case 'terlambat':
                return Peminjaman::with(['user', 'buku'])
                    ->where('StatusPeminjaman', 'Dipinjam')
                    ->whereRaw('COALESCE(TanggalPengembalian, DATE_ADD(TanggalPeminjaman, INTERVAL 3 DAY)) < ?', [Carbon::now()->format('Y-m-d')])
                    ->orderBy('TanggalPeminjaman', 'asc')
                    ->get();

            case 'buku_populer':
                return Buku::with('kategoribuku')
                    ->withCount('peminjaman')
                    ->orderBy('peminjaman_count', 'desc')
                    ->limit(20)
                    ->get();

            case 'anggota':
                return User::where('role', 'peminjam')
                    ->withCount('peminjaman')
                    ->orderBy('NamaLengkap', 'asc')
                    ->get();

            case 'peminjaman':
            default:
                return Peminjaman::with(['user', 'buku'])
                    ->whereBetween('TanggalPeminjaman', [$tglMulai, $tglSelesai])
                    ->orderBy('TanggalPeminjaman', 'desc')
                    ->get();
        }
    }
}

