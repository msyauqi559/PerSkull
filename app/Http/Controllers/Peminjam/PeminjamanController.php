<?php

namespace App\Http\Controllers\Peminjam;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Services\PeminjamanService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PeminjamanController extends Controller
{
    protected PeminjamanService $peminjamanService;

    public function __construct(PeminjamanService $peminjamanService)
    {
        $this->peminjamanService = $peminjamanService;
    }

    public function pengajuan()
    {
        $user = Auth::user();

        $daftarPengajuan = Peminjaman::with('buku')
            ->where('UserID', $user->UserID)
            ->whereIn('StatusPeminjaman', ['Menunggu', 'Ditolak'])
            ->orderBy('PeminjamanID', 'desc')
            ->get();

        return view('peminjam.pengajuan', compact('daftarPengajuan'));
    }

    public function batalkanPengajuan(int $id)
    {
        $user = Auth::user();
        $hasil = $this->peminjamanService->batalkanPengajuan($id, $user->UserID);

        if ($hasil['status']) {
            return back()->with('success', $hasil['pesan']);
        }

        return back()->with('error', $hasil['pesan']);
    }

    public function pengembalian()
    {
        $user = Auth::user();

        $daftarPinjaman = $user->pinjamanAktif()
            ->with('buku')
            ->orderBy('TanggalPeminjaman', 'asc')
            ->get();

        return view('peminjam.pengembalian', compact('daftarPinjaman'));
    }

    public function prosesPengembalian(int $id)
    {
        $user = Auth::user();
        $hasil = $this->peminjamanService->kembalikanBuku($id, $user->UserID);

        if ($hasil['status']) {
            return back()->with('success', $hasil['pesan']);
        }

        return back()->with('error', $hasil['pesan']);
    }

    public function riwayat(Request $request)
    {
        $user = Auth::user();
        $query = Peminjaman::with('buku')
            ->where('UserID', $user->UserID);

        if ($request->filled('status')) {
            $status = $request->status;
            if (in_array($status, ['Menunggu', 'Dipinjam', 'Dikembalikan', 'Ditolak'], true)) {
                $query->where('StatusPeminjaman', $status);
            } elseif ($status === 'Terlambat') {
                $query->where('StatusPeminjaman', 'Dipinjam')
                      ->whereRaw('COALESCE(TanggalPengembalian, DATE_ADD(TanggalPeminjaman, INTERVAL 3 DAY)) < ?', [now()->format('Y-m-d')]);
            }
        }

        if ($request->filled('q')) {
            $q = mb_substr(trim((string) $request->q), 0, 100);
            $escaped = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $q);
            $query->whereHas('buku', function ($b) use ($escaped) {
                $b->where('Judul', 'LIKE', "%{$escaped}%");
            });
        }

        $riwayatList = $query->orderBy('PeminjamanID', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('peminjam.riwayat', compact('riwayatList'));
    }
}
