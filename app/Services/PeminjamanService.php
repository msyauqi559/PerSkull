<?php

namespace App\Services;

use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Exception;

class PeminjamanService
{
    /**
     * Pengajuan peminjaman buku oleh peminjam (status awal Menunggu konfirmasi admin).
     */
    public function ajukanPinjam(User $user, int $bukuId, ?string $tglPinjam = null, ?string $tglKembali = null): array
    {
        if (!$user->isPeminjam()) {
            return [
                'status' => false,
                'pesan' => 'Hanya akun peminjam/anggota yang dapat mengajukan peminjaman buku.',
            ];
        }

        $today = Carbon::today();
        try {
            $start = $tglPinjam ? Carbon::parse($tglPinjam)->startOfDay() : $today->copy();
            $end = $tglKembali ? Carbon::parse($tglKembali)->startOfDay() : $start->copy()->addDays(3);
        } catch (Exception $e) {
            return [
                'status' => false,
                'pesan' => 'Format tanggal peminjaman atau kembali tidak valid.',
            ];
        }

        if ($start->lt($today)) {
            return [
                'status' => false,
                'pesan' => 'Tanggal mulai peminjaman tidak boleh sebelum hari ini.',
            ];
        }

        if ($end->lt($start)) {
            return [
                'status' => false,
                'pesan' => 'Tanggal rencana kembali tidak boleh lebih awal dari tanggal pinjam.',
            ];
        }

        if ($start->diffInDays($end) > 3) {
            return [
                'status' => false,
                'pesan' => 'Lama peminjaman maksimal 3 hari sejak tanggal pinjam.',
            ];
        }

        if ($user->hasPinjamanTerlambat()) {
            return [
                'status' => false,
                'pesan' => 'Anda masih memiliki buku yang melewati batas kembali (Terlambat). Kembalikan terlebih dahulu sebelum meminjam lagi.',
            ];
        }

        try {
            return DB::transaction(function () use ($user, $bukuId, $start, $end) {
                $buku = Buku::lockForUpdate()->find($bukuId);
                if (!$buku) {
                    return [
                        'status' => false,
                        'pesan' => 'Buku yang dipilih tidak ditemukan.',
                    ];
                }

                $sudahAda = $user->pinjamanBerjalan()
                    ->where('BukuID', $bukuId)
                    ->exists();

                if ($sudahAda) {
                    return [
                        'status' => false,
                        'pesan' => 'Anda sudah mengajukan atau sedang meminjam buku ini. Tidak boleh meminjam judul yang sama dua kali sekaligus.',
                    ];
                }

                if ($user->pinjamanBerjalan()->count() >= 3) {
                    return [
                        'status' => false,
                        'pesan' => 'Kuota maksimal 3 buku (Menunggu + Dipinjam) sudah penuh. Selesaikan atau kembalikan pinjaman lebih dulu.',
                    ];
                }

                $terpakai = Peminjaman::where('BukuID', $buku->BukuID)
                    ->whereIn('StatusPeminjaman', ['Menunggu', 'Dipinjam'])
                    ->count();

                if (((int) $buku->Stok - $terpakai) <= 0) {
                    return [
                        'status' => false,
                        'pesan' => 'Stok buku "' . $buku->Judul . '" sedang habis.',
                    ];
                }

                $peminjaman = Peminjaman::create([
                    'UserID' => $user->UserID,
                    'BukuID' => $buku->BukuID,
                    'TanggalPeminjaman' => $start->format('Y-m-d'),
                    'TanggalPengembalian' => $end->format('Y-m-d'),
                    'StatusPeminjaman' => 'Menunggu',
                ]);

                Peminjaman::simpanBatasKembali((int) $peminjaman->PeminjamanID, $end->format('Y-m-d'));

                return [
                    'status' => true,
                    'pesan' => 'Pengajuan peminjaman "' . $buku->Judul . '" dikirim dan menunggu konfirmasi admin.',
                    'data' => $peminjaman,
                ];
            });
        } catch (Exception $e) {
            return [
                'status' => false,
                'pesan' => 'Gagal memproses pengajuan peminjaman.',
            ];
        }
    }

    /**
     * Alias agar kompatibel dengan pemanggilan lama.
     */
    public function pinjamBuku(User $user, int $bukuId, ?string $tglPinjam = null, ?string $tglKembali = null): array
    {
        return $this->ajukanPinjam($user, $bukuId, $tglPinjam, $tglKembali);
    }

    /**
     * Persetujuan pengajuan peminjaman oleh admin (Menunggu -> Dipinjam).
     */
    public function setujuiPinjaman(int $peminjamanId): array
    {
        try {
            return DB::transaction(function () use ($peminjamanId) {
                $peminjaman = Peminjaman::lockForUpdate()->find($peminjamanId);
                if (!$peminjaman || $peminjaman->StatusPeminjaman !== 'Menunggu') {
                    return [
                        'status' => false,
                        'pesan' => 'Pengajuan peminjaman tidak ditemukan atau sudah diproses sebelumnya.',
                    ];
                }

                $buku = Buku::lockForUpdate()->find($peminjaman->BukuID);
                if (!$buku) {
                    return [
                        'status' => false,
                        'pesan' => 'Data buku tidak ditemukan.',
                    ];
                }

                $dipinjamCount = Peminjaman::where('BukuID', $buku->BukuID)
                    ->where('StatusPeminjaman', 'Dipinjam')
                    ->count();

                if (((int) $buku->Stok - $dipinjamCount) <= 0) {
                    return [
                        'status' => false,
                        'pesan' => 'Stok buku "' . $buku->Judul . '" tidak mencukupi untuk disetujui saat ini.',
                    ];
                }

                $today = Carbon::today();
                $start = Carbon::parse($peminjaman->TanggalPeminjaman)->startOfDay();
                $due = $peminjaman->TanggalPengembalian
                    ? Carbon::parse($peminjaman->TanggalPengembalian)->startOfDay()
                    : $start->copy()->addDays(3);

                $durasi = max(1, min(3, (int) $start->diffInDays($due)));
                if ($start->lt($today)) {
                    $start = $today->copy();
                    $due = $start->copy()->addDays($durasi);
                }

                $peminjaman->update([
                    'TanggalPeminjaman' => $start->format('Y-m-d'),
                    'TanggalPengembalian' => $due->format('Y-m-d'),
                    'StatusPeminjaman' => 'Dipinjam',
                ]);

                Peminjaman::simpanBatasKembali((int) $peminjaman->PeminjamanID, $due->format('Y-m-d'));

                return [
                    'status' => true,
                    'pesan' => 'Pengajuan untuk "' . $buku->Judul . '" disetujui. Batas kembali ' . $due->translatedFormat('d M Y') . '.',
                    'data' => $peminjaman,
                ];
            });
        } catch (Exception $e) {
            return [
                'status' => false,
                'pesan' => 'Gagal menyetujui pengajuan peminjaman.',
            ];
        }
    }

    /**
     * Penolakan pengajuan peminjaman oleh admin (Menunggu -> Ditolak).
     */
    public function tolakPinjaman(int $peminjamanId): array
    {
        try {
            return DB::transaction(function () use ($peminjamanId) {
                $peminjaman = Peminjaman::lockForUpdate()->with('buku')->find($peminjamanId);
                if (!$peminjaman || $peminjaman->StatusPeminjaman !== 'Menunggu') {
                    return [
                        'status' => false,
                        'pesan' => 'Pengajuan peminjaman tidak ditemukan atau sudah diproses sebelumnya.',
                    ];
                }

                $peminjaman->update([
                    'StatusPeminjaman' => 'Ditolak',
                ]);

                return [
                    'status' => true,
                    'pesan' => 'Pengajuan buku "' . ($peminjaman->buku->Judul ?? '') . '" ditolak.',
                ];
            });
        } catch (Exception $e) {
            return [
                'status' => false,
                'pesan' => 'Gagal menolak pengajuan peminjaman.',
            ];
        }
    }

    /**
     * Pembatalan pengajuan yang masih berstatus Menunggu oleh peminjam sendiri.
     */
    public function batalkanPengajuan(int $peminjamanId, int $userId): array
    {
        $peminjaman = Peminjaman::where('PeminjamanID', $peminjamanId)
            ->where('UserID', $userId)
            ->where('StatusPeminjaman', 'Menunggu')
            ->with('buku')
            ->first();

        if (!$peminjaman) {
            return [
                'status' => false,
                'pesan' => 'Pengajuan tidak ditemukan atau sudah diproses admin.',
            ];
        }

        $judul = $peminjaman->buku->Judul ?? 'buku';
        $pid = (int) $peminjaman->PeminjamanID;
        $peminjaman->delete();
        Peminjaman::hapusBatasKembali($pid);

        return [
            'status' => true,
            'pesan' => 'Pengajuan peminjaman "' . $judul . '" dibatalkan.',
        ];
    }

    /**
     * Memproses pengembalian buku.
     */
    public function kembalikanBuku(int $peminjamanId, ?int $userId = null): array
    {
        $query = Peminjaman::where('PeminjamanID', $peminjamanId)
            ->where('StatusPeminjaman', 'Dipinjam');

        if ($userId !== null) {
            $query->where('UserID', $userId);
        }

        $peminjaman = $query->first();

        if (!$peminjaman) {
            return [
                'status' => false,
                'pesan' => 'Data peminjaman aktif tidak ditemukan atau buku sudah dikembalikan.',
            ];
        }

        try {
            $peminjaman->update([
                'TanggalPengembalian' => Carbon::now()->format('Y-m-d'),
                'StatusPeminjaman' => 'Dikembalikan',
            ]);

            return [
                'status' => true,
                'pesan' => 'Buku "' . ($peminjaman->buku->Judul ?? '') . '" berhasil dikembalikan.',
                'data' => $peminjaman,
            ];
        } catch (Exception $e) {
            return [
                'status' => false,
                'pesan' => 'Gagal memproses pengembalian buku.',
            ];
        }
    }
}
