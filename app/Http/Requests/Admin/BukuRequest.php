<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class BukuRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $currentYear = date('Y') + 1;

        return [
            'Judul' => ['required', 'string', 'max:255'],
            'Penulis' => ['required', 'string', 'max:255'],
            'Penerbit' => ['required', 'string', 'max:255'],
            'TahunTerbit' => ['required', 'integer', 'min:1900', 'max:' . $currentYear],
            'Stok' => ['required', 'integer', 'min:0', 'max:999'],
            'kategori' => ['required', 'array', 'min:1'],
            'kategori.*' => ['integer', 'exists:kategoribuku,KategoriID'],
            'Sinopsis' => ['nullable', 'string', 'max:5000'],
            'Cover' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'Judul.required' => 'Judul buku wajib diisi.',
            'Penulis.required' => 'Nama penulis wajib diisi.',
            'Penerbit.required' => 'Nama penerbit wajib diisi.',
            'TahunTerbit.required' => 'Tahun terbit wajib diisi.',
            'TahunTerbit.integer' => 'Tahun terbit harus berupa angka.',
            'TahunTerbit.min' => 'Tahun terbit tidak valid (minimal tahun 1900).',
            'TahunTerbit.max' => 'Tahun terbit tidak boleh melebihi tahun depan.',
            'Stok.required' => 'Jumlah stok buku wajib diisi.',
            'Stok.integer' => 'Jumlah stok buku harus berupa angka bulat.',
            'Stok.min' => 'Jumlah stok minimal 0.',
            'Stok.max' => 'Jumlah stok maksimal 999.',
            'kategori.required' => 'Pilih minimal satu kategori buku.',
            'kategori.min' => 'Pilih minimal satu kategori buku.',
            'Cover.image' => 'File cover harus berupa gambar.',
            'Cover.mimes' => 'Format cover yang didukung: JPEG, PNG, JPG, WEBP.',
            'Cover.max' => 'Ukuran file cover maksimal 2 MB.',
        ];
    }
}

