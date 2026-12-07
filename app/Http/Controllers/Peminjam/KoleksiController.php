<?php

namespace App\Http\Controllers\Peminjam;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\KoleksiPribadi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KoleksiController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $koleksiList = KoleksiPribadi::with(['buku.kategoribuku', 'buku.peminjaman'])
            ->where('UserID', $user->UserID)
            ->orderBy('KoleksiID', 'desc')
            ->paginate(12);

        return view('peminjam.koleksi', compact('koleksiList'));
    }

    public function store(int $bukuId)
    {
        $user = Auth::user();
        $buku = Buku::findOrFail($bukuId);

        KoleksiPribadi::firstOrCreate([
            'UserID' => $user->UserID,
            'BukuID' => $buku->BukuID,
        ]);

        return back()->with('success', 'Buku "' . $buku->Judul . '" telah ditambahkan ke koleksi Anda.');
    }

    public function destroy(int $bukuId)
    {
        $user = Auth::user();

        KoleksiPribadi::where('UserID', $user->UserID)
            ->where('BukuID', $bukuId)
            ->delete();

        return back()->with('success', 'Buku telah dihapus dari koleksi Anda.');
    }
}

