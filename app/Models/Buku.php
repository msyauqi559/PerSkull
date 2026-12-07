<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    protected $table = 'buku';
    protected $primaryKey = 'BukuID';
    public $timestamps = false;

    protected $fillable = [
        'Judul',
        'Penulis',
        'Penerbit',
        'TahunTerbit',
        'Stok',
        'Sinopsis',
        'Cover',
    ];

    // Relasi many-to-many ke kategori buku lewat tabel pivot kategoribuku_relasi
    public function kategoribuku()
    {
        return $this->belongsToMany(
            KategoriBuku::class,
            'kategoribuku_relasi',
            'BukuID',
            'KategoriID',
            'BukuID',
            'KategoriID'
        )->withPivot('KategoriBukuID');
    }

    // Relasi ke riwayat peminjaman
    public function peminjaman()
    {
        return $this->hasMany(Peminjaman::class, 'BukuID', 'BukuID');
    }

    // Relasi ke ulasan
    public function ulasanbuku()
    {
        return $this->hasMany(UlasanBuku::class, 'BukuID', 'BukuID');
    }

    // Relasi ke koleksi pribadi
    public function koleksipribadi()
    {
        return $this->hasMany(KoleksiPribadi::class, 'BukuID', 'BukuID');
    }

    // Peminjaman menunggu persetujuan dan sedang dipinjam (mengurangi stok tersedia)
    public function pinjamanTerpakai()
    {
        return $this->hasMany(Peminjaman::class, 'BukuID', 'BukuID')
            ->whereIn('StatusPeminjaman', ['Menunggu', 'Dipinjam']);
    }

    public function getJumlahTerpakaiAttribute(): int
    {
        if (isset($this->attributes['pinjaman_terpakai_count'])) {
            return (int) $this->attributes['pinjaman_terpakai_count'];
        }

        if ($this->relationLoaded('peminjaman')) {
            return $this->peminjaman->whereIn('StatusPeminjaman', ['Menunggu', 'Dipinjam'])->count();
        }

        return $this->pinjamanTerpakai()->count();
    }

    public function getStokTersediaAttribute(): int
    {
        return max(0, (int) ($this->Stok ?? 0) - $this->jumlah_terpakai);
    }

    // Ketersediaan buku: tersedia jika sisa stok (Stok - Menunggu - Dipinjam) > 0
    public function getIsTersediaAttribute(): bool
    {
        return $this->stok_tersedia > 0;
    }

    public function isTersedia(): bool
    {
        return $this->is_tersedia;
    }

    // Mengambil data peminjaman yang sedang aktif (jika ada)
    public function getPinjamanAktifAttribute()
    {
        if ($this->relationLoaded('peminjaman')) {
            return $this->peminjaman->firstWhere('StatusPeminjaman', 'Dipinjam');
        }

        return $this->peminjaman()->where('StatusPeminjaman', 'Dipinjam')->with('user')->first();
    }

    // Rata-rata rating ulasan buku
    public function getRatingRataRataAttribute(): float
    {
        if (isset($this->attributes['ulasanbuku_avg_rating'])) {
            return round((float) $this->attributes['ulasanbuku_avg_rating'], 1);
        }

        if ($this->relationLoaded('ulasanbuku')) {
            return round((float) ($this->ulasanbuku->avg('Rating') ?? 0), 1);
        }

        return round((float) ($this->ulasanbuku()->avg('Rating') ?? 0), 1);
    }

    // Total berapa kali buku dipinjam
    public function getTotalPeminjamanAttribute(): int
    {
        if (isset($this->attributes['peminjaman_count'])) {
            return (int) $this->attributes['peminjaman_count'];
        }

        if ($this->relationLoaded('peminjaman')) {
            return $this->peminjaman->count();
        }

        return $this->peminjaman()->count();
    }
}

