<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KategoriBuku extends Model
{
    protected $table = 'kategoribuku';
    protected $primaryKey = 'KategoriID';
    public $timestamps = false;

    protected $fillable = [
        'NamaKategori',
    ];

    // Relasi many-to-many ke buku lewat tabel pivot kategoribuku_relasi
    public function buku()
    {
        return $this->belongsToMany(
            Buku::class,
            'kategoribuku_relasi',
            'KategoriID',
            'BukuID',
            'KategoriID',
            'BukuID'
        )->withPivot('KategoriBukuID');
    }
}

