<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'Username' => [
                'required',
                'string',
                function (string $attribute, mixed $value, \Closure $fail) {
                    $val = trim((string) $value);
                    if (str_contains($val, '@') && !preg_match('/^[^@\s]+@gmail\.com$/i', $val)) {
                        $fail('Email harus menggunakan alamat @gmail.com.');
                    }
                },
            ],
            'Password' => ['required', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'Username.required' => 'Email atau username wajib diisi.',
            'Password.required' => 'Password wajib diisi.',
        ];
    }
}

