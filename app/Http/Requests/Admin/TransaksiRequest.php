<?php

namespace App\Http\Requests\Admin;

use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;

class TransaksiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'UserID' => ['required', 'integer', 'exists:user,UserID'],
            'BukuID' => ['required', 'integer', 'exists:buku,BukuID'],
            'TanggalPeminjaman' => ['required', 'date', 'after_or_equal:today'],
            'TanggalPengembalian' => [
                'required',
                'date',
                'after_or_equal:TanggalPeminjaman',
                function ($attribute, $value, $fail) {
                    if (!$this->TanggalPeminjaman || !$value) {
                        return;
                    }
                    try {
                        $start = Carbon::parse($this->TanggalPeminjaman)->startOfDay();
                        $end = Carbon::parse($value)->startOfDay();
                        if ($start->diffInDays($end) > 3) {
                            $fail('Batas lama peminjaman maksimal 3 hari dari tanggal pinjam.');
                        }
                    } catch (\Exception $e) {
                        $fail('Format tanggal kembali tidak valid.');
                    }
                },
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'UserID.required' => 'Pilih anggota peminjam.',
            'UserID.exists' => 'Anggota yang dipilih tidak terdaftar di sistem.',
            'BukuID.required' => 'Pilih buku yang dipinjam.',
            'BukuID.exists' => 'Buku yang dipilih tidak terdaftar di sistem.',
            'TanggalPeminjaman.required' => 'Tanggal peminjaman wajib diisi.',
            'TanggalPeminjaman.date' => 'Format tanggal peminjaman tidak valid.',
            'TanggalPeminjaman.after_or_equal' => 'Tanggal peminjaman tidak boleh memilih hari yang sudah lewat.',
            'TanggalPengembalian.required' => 'Tanggal rencana kembali wajib diisi.',
            'TanggalPengembalian.date' => 'Format tanggal kembali tidak valid.',
            'TanggalPengembalian.after_or_equal' => 'Tanggal kembali tidak boleh lebih awal dari tanggal peminjaman.',
        ];
    }
}
