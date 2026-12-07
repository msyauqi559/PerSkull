<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class KategoriRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $kategoriId = $this->route('id');

        return [
            'NamaKategori' => [
                'required',
                'string',
                'max:100',
                Rule::unique('kategoribuku', 'NamaKategori')->ignore($kategoriId, 'KategoriID'),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'NamaKategori.required' => 'Nama kategori wajib diisi.',
            'NamaKategori.max' => 'Nama kategori maksimal 100 karakter.',
            'NamaKategori.unique' => 'Nama kategori sudah ada, gunakan nama lain.',
        ];
    }
}

