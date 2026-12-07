<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\Buku;
use App\Models\User;
use App\Services\PeminjamanService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    protected PeminjamanService $peminjamanService;

    public function __construct(PeminjamanService $peminjamanService)
    {
        $this->peminjamanService = $peminjamanService;
    }

    public function showLoginForm()
    {
        if (Auth::check()) {
            return Auth::user()->isAdmin()
                ? redirect()->route('admin.dashboard')
                : redirect()->route('peminjam.beranda');
        }

        $pendingBuku = null;
        if (session()->has('pinjam_buku_id')) {
            $pendingBuku = Buku::find(session('pinjam_buku_id'));
        }

        return view('auth.login', compact('pendingBuku'));
    }

    public function login(LoginRequest $request)
    {
        $input = trim($request->Username);
        $emailInput = str_contains($input, '@') ? strtolower($input) : $input;

        // Cari berdasarkan Username ATAU Email (tanpa remember me)
        $user = User::where(function ($query) use ($input, $emailInput) {
            $query->where('Username', $input)
                  ->orWhere('Email', $emailInput);
        })->first();

        // Validasi identitas dan password dengan pesan umum (tidak membocorkan peran)
        if (!$user || !Hash::check($request->Password, $user->Password)) {
            return back()->withInput($request->only('Username'))->withErrors([
                'Username' => 'Username/email atau password salah.',
            ]);
        }

        Auth::login($user);
        $request->session()->regenerate();

        // Jika user adalah admin, buang pilihan buku tertunda dan arahkan langsung ke dashboard
        if ($user->isAdmin()) {
            $request->session()->forget(['pinjam_buku_id', 'pinjam_tgl_mulai', 'pinjam_tgl_selesai', 'url.intended']);

            return redirect()->route('admin.dashboard')
                ->with('success', 'Selamat datang, ' . $user->NamaLengkap . '!');
        }

        // Cek jika ada antrean pengajuan peminjaman buku sementara di session (khusus peminjam)
        if ($request->session()->has('pinjam_buku_id')) {
            $bukuId = (int) $request->session()->pull('pinjam_buku_id');
            $tglMulai = $request->session()->pull('pinjam_tgl_mulai');
            $tglSelesai = $request->session()->pull('pinjam_tgl_selesai');
            $hasil = $this->peminjamanService->ajukanPinjam($user, $bukuId, $tglMulai, $tglSelesai);

            if ($hasil['status']) {
                return redirect()->route('peminjam.pengajuan')->with('success', $hasil['pesan']);
            } else {
                return redirect()->route('peminjam.beranda')->with('error', $hasil['pesan']);
            }
        }

        $intended = $request->session()->get('url.intended', '');
        if ($intended && str_contains($intended, '/admin')) {
            $request->session()->forget('url.intended');
        }

        return redirect()->intended(route('peminjam.beranda'))
            ->with('success', 'Selamat datang kembali, ' . $user->NamaLengkap . '!');
    }

    public function logout(Request $request)
    {
        $isAdmin = Auth::check() && Auth::user()->isAdmin();

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if ($isAdmin) {
            return redirect()->route('login')
                ->with('success', 'Anda telah keluar.');
        }

        return redirect()->route('public.beranda')
            ->with('success', 'Anda telah keluar.');
    }
}
