<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    protected $table = 'peminjaman';
    protected $primaryKey = 'PeminjamanID';
    public $timestamps = false;

    protected static ?array $dueDateCache = null;

    protected $fillable = [
        'UserID',
        'BukuID',
        'TanggalPeminjaman',
        'TanggalPengembalian',
        'StatusPeminjaman',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'UserID', 'UserID');
    }

    public function buku()
    {
        return $this->belongsTo(Buku::class, 'BukuID', 'BukuID');
    }

    private static function dueDateFilePath(): string
    {
        return storage_path('app/jatuh_tempo_peminjaman.json');
    }

    public static function ambilBatasKembali(int $peminjamanId): ?string
    {
        if (self::$dueDateCache === null) {
            $path = self::dueDateFilePath();
            if (is_file($path)) {
                $decoded = json_decode((string) file_get_contents($path), true);
                self::$dueDateCache = is_array($decoded) ? $decoded : [];
            } else {
                self::$dueDateCache = [];
            }
        }

        $val = self::$dueDateCache[(string) $peminjamanId] ?? null;
        return is_string($val) && $val !== '' ? $val : null;
    }

    public static function simpanBatasKembali(int $peminjamanId, string $dueDate): void
    {
        self::ambilBatasKembali($peminjamanId);
        self::$dueDateCache[(string) $peminjamanId] = Carbon::parse($dueDate)->format('Y-m-d');
        $path = self::dueDateFilePath();
        if (!is_dir(dirname($path))) {
            mkdir(dirname($path), 0755, true);
        }
        file_put_contents($path, json_encode(self::$dueDateCache));
    }

    public static function hapusBatasKembali(int $peminjamanId): void
    {
        self::ambilBatasKembali($peminjamanId);
        if (isset(self::$dueDateCache[(string) $peminjamanId])) {
            unset(self::$dueDateCache[(string) $peminjamanId]);
            file_put_contents(self::dueDateFilePath(), json_encode(self::$dueDateCache));
        }
    }

    // Tanggal jatuh tempo: baca rencana kembali aktif, lalu catatan historis, terakhir fallback +3 hari
    public function getTanggalJatuhTempoAttribute(): string
    {
        if (in_array($this->StatusPeminjaman, ['Menunggu', 'Dipinjam'], true) && !empty($this->TanggalPengembalian)) {
            return Carbon::parse($this->TanggalPengembalian)->format('Y-m-d');
        }

        $saved = $this->PeminjamanID ? self::ambilBatasKembali((int) $this->PeminjamanID) : null;
        if ($saved !== null) {
            return $saved;
        }

        return Carbon::parse($this->TanggalPeminjaman)->addDays(3)->format('Y-m-d');
    }

    public function getIsTerlambatAttribute(): bool
    {
        if ($this->StatusPeminjaman !== 'Dipinjam') {
            return false;
        }

        $jatuhTempo = Carbon::parse($this->tanggal_jatuh_tempo)->startOfDay();
        return now()->startOfDay()->gt($jatuhTempo);
    }

    public function getHariTerlambatAttribute(): int
    {
        if (!$this->is_terlambat) {
            return 0;
        }

        $jatuhTempo = Carbon::parse($this->tanggal_jatuh_tempo)->startOfDay();
        return (int) $jatuhTempo->diffInDays(now()->startOfDay());
    }
}
