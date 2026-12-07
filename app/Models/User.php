<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    // Pemetaan tabel database
    protected $table = 'user';
    protected $primaryKey = 'UserID';
    public $timestamps = false;

    // Kolom yang dapat diisi massal
    protected $fillable = [
        'Username',
        'Password',
        'Email',
        'NamaLengkap',
        'Alamat',
        'role',
    ];

    // Kolom yang disembunyikan saat serialisasi
    protected $hidden = [
        'Password',
    ];

    // Override untuk sistem autentikasi Laravel agar membaca kolom Password
    public function getAuthPassword()
    {
        return $this->Password;
    }

    public function getAuthPasswordName()
    {
        return 'Password';
    }

    public function getRememberTokenName()
    {
        return '';
    }

    public function getAuthIdentifierName()
    {
        return 'UserID';
    }

    // Pengecekan role pengguna
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isPeminjam(): bool
    {
        return $this->role === 'peminjam';
    }

    // Relasi ke peminjaman
    public function peminjaman()
    {
        return $this->hasMany(Peminjaman::class, 'UserID', 'UserID');
    }

    // Relasi ke peminjaman yang sedang aktif (berstatus Dipinjam)
    public function pinjamanAktif()
    {
        return $this->hasMany(Peminjaman::class, 'UserID', 'UserID')
            ->where('StatusPeminjaman', 'Dipinjam');
    }

    // Relasi ke pengajuan yang menunggu konfirmasi admin
    public function pinjamanMenunggu()
    {
        return $this->hasMany(Peminjaman::class, 'UserID', 'UserID')
            ->where('StatusPeminjaman', 'Menunggu');
    }

    // Relasi ke seluruh pinjaman berjalan (Menunggu + Dipinjam) untuk batas kuota maksimal 3
    public function pinjamanBerjalan()
    {
        return $this->hasMany(Peminjaman::class, 'UserID', 'UserID')
            ->whereIn('StatusPeminjaman', ['Menunggu', 'Dipinjam']);
    }

    // Cek apakah anggota memiliki pinjaman terlambat (blokir pinjam sementara)
    public function hasPinjamanTerlambat(): bool
    {
        return $this->pinjamanAktif()
            ->whereRaw('COALESCE(TanggalPengembalian, DATE_ADD(TanggalPeminjaman, INTERVAL 3 DAY)) < ?', [now()->format('Y-m-d')])
            ->exists();
    }

    // Relasi ke ulasan buku
    public function ulasanbuku()
    {
        return $this->hasMany(UlasanBuku::class, 'UserID', 'UserID');
    }

    // Relasi ke koleksi pribadi
    public function koleksipribadi()
    {
        return $this->hasMany(KoleksiPribadi::class, 'UserID', 'UserID');
    }
}
