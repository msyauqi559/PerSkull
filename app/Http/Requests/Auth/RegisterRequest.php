<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('Email')) {
            $this->merge([
                'Email' => strtolower(trim((string) $this->Email)),
            ]);
        }
    }

    public function rules(): array
    {
        return [
            'NamaLengkap' => ['required', 'string', 'max:255'],
            'Username' => ['required', 'string', 'max:50', 'alpha_dash', 'unique:user,Username'],
            'Email' => [
                'required',
                'string',
                'email',
                'max:255',
                'regex:/^[^@\s]+@gmail\.com$/i',
                'unique:user,Email',
            ],
            'Password' => [
                'required',
                'string',
                Password::min(8)->mixedCase()->numbers()->symbols(),
                'confirmed',
            ],
            'Alamat' => ['required', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'NamaLengkap.required' => 'Nama lengkap wajib diisi.',
            'NamaLengkap.max' => 'Nama lengkap maksimal 255 karakter.',
            'Username.required' => 'Username wajib diisi.',
            'Username.alpha_dash' => 'Username hanya boleh berupa huruf, angka, tanda strip, atau garis bawah.',
            'Username.unique' => 'Username sudah dipakai, coba username lain.',
            'Email.required' => 'Email wajib diisi.',
            'Email.email' => 'Format email tidak valid.',
            'Email.regex' => 'Email harus menggunakan alamat @gmail.com.',
            'Email.unique' => 'Email sudah terdaftar, gunakan email lain.',
            'Password.required' => 'Password wajib diisi.',
            'Password.min' => 'Password minimal harus 8 karakter.',
            'Password.password.mixed' => 'Password harus mengandung huruf besar dan huruf kecil.',
            'Password.password.letters' => 'Password harus mengandung minimal satu huruf.',
            'Password.password.numbers' => 'Password harus mengandung minimal satu angka.',
            'Password.password.symbols' => 'Password harus mengandung minimal satu karakter khusus.',
            'Password.confirmed' => 'Konfirmasi password tidak cocok.',
            'Alamat.required' => 'Alamat tempat tinggal wajib diisi.',
        ];
    }
}

