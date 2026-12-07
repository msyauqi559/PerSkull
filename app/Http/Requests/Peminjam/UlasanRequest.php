<?php

namespace App\Http\Requests\Peminjam;

use Illuminate\Foundation\Http\FormRequest;

class UlasanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'Ulasan' => ['required', 'string', 'min:5', 'max:2000'],
            'Rating' => ['required', 'integer', 'min:1', 'max:5'],
        ];
    }

    public function messages(): array
    {
        return [
            'Ulasan.required' => 'Tulis ulasan Anda tentang buku ini.',
            'Ulasan.min' => 'Ulasan minimal 5 karakter.',
            'Ulasan.max' => 'Ulasan maksimal 2000 karakter.',
            'Rating.required' => 'Pilih rating bintang 1 sampai 5.',
            'Rating.integer' => 'Nilai rating harus berupa bilangan bulat.',
            'Rating.min' => 'Rating minimal 1 bintang.',
            'Rating.max' => 'Rating maksimal 5 bintang.',
        ];
    }
}

