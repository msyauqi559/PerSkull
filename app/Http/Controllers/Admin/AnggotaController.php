<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AnggotaRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AnggotaController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('role', 'peminjam')
            ->withCount(['peminjaman', 'pinjamanAktif']);

        if ($request->filled('q')) {
            $q = mb_substr(trim((string) $request->q), 0, 100);
            $escaped = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $q);
            $query->where(function ($w) use ($escaped) {
                $w->where('NamaLengkap', 'LIKE', "%{$escaped}%")
                  ->orWhere('Username', 'LIKE', "%{$escaped}%")
                  ->orWhere('Email', 'LIKE', "%{$escaped}%")
                  ->orWhere('Alamat', 'LIKE', "%{$escaped}%");
            });
        }

        $anggotaList = $query->orderBy('UserID', 'desc')->paginate(10)->withQueryString();

        return view('admin.anggota.index', compact('anggotaList'));
    }

    public function create()
    {
        return view('admin.anggota.create');
    }

    public function store(AnggotaRequest $request)
    {
        User::create([
            'NamaLengkap' => $request->NamaLengkap,
            'Username' => $request->Username,
            'Email' => strtolower(trim($request->Email)),
            'Password' => Hash::make($request->Password),
            'Alamat' => $request->Alamat,
            'role' => 'peminjam',
        ]);

        return redirect()->route('admin.anggota.index')
            ->with('success', 'Anggota baru atas nama ' . $request->NamaLengkap . ' berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $anggota = User::where('role', 'peminjam')->findOrFail($id);
        return view('admin.anggota.edit', compact('anggota'));
    }

    public function update(AnggotaRequest $request, int $id)
    {
        $anggota = User::where('role', 'peminjam')->findOrFail($id);

        $data = [
            'NamaLengkap' => $request->NamaLengkap,
            'Username' => $request->Username,
            'Email' => strtolower(trim($request->Email)),
            'Alamat' => $request->Alamat,
        ];

        // Jika password diisi, update password
        if ($request->filled('Password')) {
            $data['Password'] = Hash::make($request->Password);
        }

        $anggota->update($data);

        return redirect()->route('admin.anggota.index')
            ->with('success', 'Data anggota ' . $anggota->NamaLengkap . ' berhasil diperbarui.');
    }

    public function destroy(int $id)
    {
        $anggota = User::where('role', 'peminjam')->findOrFail($id);

        // Aturan: Anggota yang masih punya pinjaman aktif atau riwayat transaksi tidak boleh dihapus
        if ($anggota->pinjamanAktif()->exists()) {
            return back()->with('error', 'Anggota ' . $anggota->NamaLengkap . ' tidak dapat dihapus karena masih memiliki pinjaman buku yang aktif.');
        }

        if ($anggota->peminjaman()->exists()) {
            return back()->with('error', 'Anggota ' . $anggota->NamaLengkap . ' tidak dapat dihapus karena memiliki riwayat peminjaman di sistem.');
        }

        // Hapus ulasan dan koleksi pribadi terkait anggota ini
        $anggota->ulasanbuku()->delete();
        $anggota->koleksipribadi()->delete();
        // Hapus riwayat pinjaman lama jika ada
        $anggota->peminjaman()->delete();
        $anggota->delete();

        return redirect()->route('admin.anggota.index')
            ->with('success', 'Data anggota berhasil dihapus dari sistem.');
    }
}

