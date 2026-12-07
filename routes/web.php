<?php

use Illuminate\Support\Facades\Route;

// Import Controllers
use App\Http\Controllers\Public\BerandaController as PublicBerandaController;
use App\Http\Controllers\Public\KatalogController as PublicKatalogController;

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;

use App\Http\Controllers\Peminjam\BerandaController as PeminjamBerandaController;
use App\Http\Controllers\Peminjam\PeminjamanController as PeminjamPeminjamanController;
use App\Http\Controllers\Peminjam\KoleksiController as PeminjamKoleksiController;
use App\Http\Controllers\Peminjam\UlasanController as PeminjamUlasanController;

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\BukuController as AdminBukuController;
use App\Http\Controllers\Admin\KategoriController as AdminKategoriController;
use App\Http\Controllers\Admin\TransaksiController as AdminTransaksiController;
use App\Http\Controllers\Admin\AnggotaController as AdminAnggotaController;
use App\Http\Controllers\Admin\LaporanController as AdminLaporanController;

// ========================================================
// 1. RUTE PUBLIK (Dapat Diakses Tamu & Peminjam; Admin Dialihkan)
// ========================================================
Route::middleware('not.admin')->group(function () {
    Route::get('/', [PublicBerandaController::class, 'index'])->name('public.beranda');
    Route::get('/katalog', [PublicKatalogController::class, 'index'])->name('public.katalog');
    Route::get('/buku/{id}', [PublicKatalogController::class, 'show'])->name('public.buku.detail');
    Route::post('/buku/{id}/pinjam', [PublicKatalogController::class, 'pinjam'])->name('public.buku.pinjam');

    Route::permanentRedirect('/tentang', '/#tentang')->name('public.tentang');
    Route::permanentRedirect('/panduan', '/#panduan')->name('public.panduan');
    Route::permanentRedirect('/kontak', '/#kontak')->name('public.kontak');
});

// ========================================================
// 2. RUTE AUTENTIKASI (LOGIN & REGISTER)
// ========================================================
Route::middleware(['not.admin', 'guest'])->group(function () {
    // Login Tunggal
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.process');

    // Registrasi Peminjam
    Route::get('/daftar', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::get('/register', [RegisterController::class, 'showRegistrationForm']);
    Route::post('/daftar', [RegisterController::class, 'register'])->name('register.process');
    Route::post('/register', [RegisterController::class, 'register']);
});

// /admin/login hanya redirect ke /login (FASE 1)
Route::get('/admin/login', function () {
    return redirect()->route('login');
})->name('admin.login');

// Logout
Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// ========================================================
// 3. RUTE PEMINJAM (Wajib Login & Role Peminjam)
// ========================================================
Route::middleware(['auth', 'role:peminjam'])->group(function () {
    Route::get('/beranda', [PeminjamBerandaController::class, 'index'])->name('peminjam.beranda');
    
    // Pengajuan Peminjaman
    Route::get('/pengajuan', [PeminjamPeminjamanController::class, 'pengajuan'])->name('peminjam.pengajuan');
    Route::delete('/pengajuan/{id}', [PeminjamPeminjamanController::class, 'batalkanPengajuan'])->name('peminjam.pengajuan.batal');

    // Pengembalian Buku
    Route::get('/pengembalian', [PeminjamPeminjamanController::class, 'pengembalian'])->name('peminjam.pengembalian');
    Route::post('/pengembalian/{id}', [PeminjamPeminjamanController::class, 'prosesPengembalian'])->name('peminjam.kembalikan');
    
    // Riwayat Peminjaman
    Route::get('/riwayat', [PeminjamPeminjamanController::class, 'riwayat'])->name('peminjam.riwayat');
    
    // Koleksi Pribadi
    Route::get('/koleksi', [PeminjamKoleksiController::class, 'index'])->name('peminjam.koleksi');
    Route::post('/koleksi/{bukuId}', [PeminjamKoleksiController::class, 'store'])->name('peminjam.koleksi.tambah');
    Route::delete('/koleksi/{bukuId}', [PeminjamKoleksiController::class, 'destroy'])->name('peminjam.koleksi.hapus');
    
    // Ulasan Buku
    Route::post('/ulasan/{bukuId}', [PeminjamUlasanController::class, 'store'])->name('peminjam.ulasan.kirim');
});

// ========================================================
// 4. RUTE ADMIN (Wajib Login & Role Admin)
// ========================================================
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // CRUD Data Buku & Pengaturan Sampul Beranda
    Route::get('/buku', [AdminBukuController::class, 'index'])->name('buku.index');
    Route::post('/buku/sampul-beranda', [AdminBukuController::class, 'simpanSampulBeranda'])->name('buku.hero_covers');
    Route::get('/buku/tambah', [AdminBukuController::class, 'create'])->name('buku.create');
    Route::post('/buku', [AdminBukuController::class, 'store'])->name('buku.store');
    Route::get('/buku/{id}/edit', [AdminBukuController::class, 'edit'])->name('buku.edit');
    Route::put('/buku/{id}', [AdminBukuController::class, 'update'])->name('buku.update');
    Route::delete('/buku/{id}', [AdminBukuController::class, 'destroy'])->name('buku.destroy');

    // CRUD Kategori Buku
    Route::get('/kategori', [AdminKategoriController::class, 'index'])->name('kategori.index');
    Route::post('/kategori', [AdminKategoriController::class, 'store'])->name('kategori.store');
    Route::put('/kategori/{id}', [AdminKategoriController::class, 'update'])->name('kategori.update');
    Route::delete('/kategori/{id}', [AdminKategoriController::class, 'destroy'])->name('kategori.destroy');

    // Transaksi Peminjaman (CRUD)
    Route::get('/transaksi', [AdminTransaksiController::class, 'index'])->name('transaksi.index');
    Route::get('/transaksi/tambah', [AdminTransaksiController::class, 'create'])->name('transaksi.create');
    Route::post('/transaksi', [AdminTransaksiController::class, 'store'])->name('transaksi.store');
    Route::post('/transaksi/{id}/setujui', [AdminTransaksiController::class, 'setujui'])->name('transaksi.setujui');
    Route::post('/transaksi/{id}/tolak', [AdminTransaksiController::class, 'tolak'])->name('transaksi.tolak');
    Route::post('/transaksi/{id}/kembalikan', [AdminTransaksiController::class, 'kembalikan'])->name('transaksi.kembalikan');
    Route::delete('/transaksi/{id}', [AdminTransaksiController::class, 'destroy'])->name('transaksi.destroy');

    // Kelola Anggota (CRUD)
    Route::get('/anggota', [AdminAnggotaController::class, 'index'])->name('anggota.index');
    Route::get('/anggota/tambah', [AdminAnggotaController::class, 'create'])->name('anggota.create');
    Route::post('/anggota', [AdminAnggotaController::class, 'store'])->name('anggota.store');
    Route::get('/anggota/{id}/edit', [AdminAnggotaController::class, 'edit'])->name('anggota.edit');
    Route::put('/anggota/{id}', [AdminAnggotaController::class, 'update'])->name('anggota.update');
    Route::delete('/anggota/{id}', [AdminAnggotaController::class, 'destroy'])->name('anggota.destroy');

    // Generate & Cetak Laporan
    Route::get('/laporan', [AdminLaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/cetak', [AdminLaporanController::class, 'cetak'])->name('laporan.cetak');
});

// Fallback 404 agar session/auth terbaca di halaman 404 sesuai peran
Route::fallback(function () {
    abort(404);
});
