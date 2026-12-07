<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class AnggotaRequest extends FormRequest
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
        $routeAnggota = $this->route('anggota');
        $userId = $this->route('id') ?? (is_object($routeAnggota) ? $routeAnggota->UserID : $routeAnggota);

        $rules = [
            'NamaLengkap' => ['required', 'string', 'max:255'],
            'Username' => [
                'required',
                'string',
                'max:50',
                'alpha_dash',
                Rule::unique('user', 'Username')->ignore($userId, 'UserID'),
            ],
            'Email' => [
                'required',
                'string',
                'email',
                'max:255',
                'regex:/^[^@\s]+@gmail\.com$/i',
                Rule::unique('user', 'Email')->ignore($userId, 'UserID'),
            ],
            'Alamat' => ['required', 'string', 'max:500'],
        ];

        $passwordRule = Password::min(8)->mixedCase()->numbers()->symbols();

        // Jika tambah baru: password wajib. Jika edit: password opsional.
        if ($this->isMethod('POST')) {
            $rules['Password'] = ['required', 'string', $passwordRule];
        } else {
            $rules['Password'] = ['nullable', 'string', $passwordRule];
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'NamaLengkap.required' => 'Nama lengkap wajib diisi.',
            'Username.required' => 'Username wajib diisi.',
            'Username.alpha_dash' => 'Username hanya boleh berupa huruf, angka, tanda strip, atau garis bawah.',
            'Username.unique' => 'Username sudah digunakan, pilih username lain.',
            'Email.required' => 'Email wajib diisi.',
            'Email.email' => 'Format email tidak valid.',
            'Email.regex' => 'Email harus menggunakan alamat @gmail.com.',
            'Email.unique' => 'Email sudah terdaftar, gunakan email lain.',
            'Password.required' => 'Password wajib diisi untuk anggota baru.',
            'Password.min' => 'Password minimal harus 8 karakter.',
            'Password.password.mixed' => 'Password harus mengandung huruf besar dan huruf kecil.',
            'Password.password.letters' => 'Password harus mengandung minimal satu huruf.',
            'Password.password.numbers' => 'Password harus mengandung minimal satu angka.',
            'Password.password.symbols' => 'Password harus mengandung minimal satu karakter khusus.',
            'Alamat.required' => 'Alamat tinggal wajib diisi.',
        ];
    }
}

