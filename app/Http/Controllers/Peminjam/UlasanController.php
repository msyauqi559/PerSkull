<?php

namespace App\Http\Controllers\Peminjam;

use App\Http\Controllers\Controller;
use App\Http\Requests\Peminjam\UlasanRequest;
use App\Models\Buku;
use App\Models\UlasanBuku;
use Illuminate\Support\Facades\Auth;

class UlasanController extends Controller
{
    public function store(UlasanRequest $request, int $bukuId)
    {
        $user = Auth::user();
        $buku = Buku::findOrFail($bukuId);

        // Aturan: Hanya peminjam yang pernah meminjam buku ini yang boleh memberi ulasan
        $pernahPinjam = $user->peminjaman()
            ->where('BukuID', $buku->BukuID)
            ->exists();

        if (!$pernahPinjam) {
            return back()->with('error', 'Anda hanya dapat memberikan ulasan pada buku yang sudah pernah Anda pinjam.');
        }

        UlasanBuku::updateOrCreate(
            [
                'UserID' => $user->UserID,
                'BukuID' => $buku->BukuID,
            ],
            [
                'Ulasan' => $request->Ulasan,
                'Rating' => (int) $request->Rating,
            ]
        );

        return back()->with('success', 'Terima kasih! Ulasan dan rating Anda telah berhasil disimpan.');
    }
}

