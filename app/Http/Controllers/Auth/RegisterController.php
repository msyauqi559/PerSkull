<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        if (Auth::check()) {
            return Auth::user()->isAdmin()
                ? redirect()->route('admin.dashboard')
                : redirect()->route('peminjam.beranda');
        }

        return view('auth.register');
    }

    public function register(RegisterRequest $request)
    {
        User::create([
            'NamaLengkap' => $request->NamaLengkap,
            'Username' => $request->Username,
            'Email' => strtolower(trim($request->Email)),
            'Password' => Hash::make($request->Password),
            'Alamat' => $request->Alamat,
            'role' => 'peminjam',
        ]);

        return redirect()->route('login')
            ->with('success', 'Pendaftaran akun anggota berhasil. Silakan masuk dengan akun baru Anda.');
    }
}

