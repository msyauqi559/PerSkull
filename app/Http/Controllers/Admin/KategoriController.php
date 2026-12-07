<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\KategoriRequest;
use App\Models\KategoriBuku;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function index()
    {
        $kategoriList = KategoriBuku::withCount('buku')
            ->orderBy('NamaKategori')
            ->paginate(15);

        return view('admin.kategori.index', compact('kategoriList'));
    }

    public function store(KategoriRequest $request)
    {
        KategoriBuku::create([
            'NamaKategori' => $request->NamaKategori,
        ]);

        return redirect()->route('admin.kategori.index')
            ->with('success', 'Kategori "' . $request->NamaKategori . '" berhasil ditambahkan.');
    }

    public function update(KategoriRequest $request, int $id)
    {
        $kategori = KategoriBuku::findOrFail($id);
        $kategori->update([
            'NamaKategori' => $request->NamaKategori,
        ]);

        return redirect()->route('admin.kategori.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(int $id)
    {
        $kategori = KategoriBuku::findOrFail($id);

        // Jangan hapus jika kategori masih dipakai oleh buku
        if ($kategori->buku()->exists()) {
            return back()->with('error', 'Kategori "' . $kategori->NamaKategori . '" tidak dapat dihapus karena masih digunakan oleh buku.');
        }

        $kategori->delete();

        return redirect()->route('admin.kategori.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }
}

