<?php

namespace App\Models;

use App\Support\BersihkanCacheSitus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

/**
 * Pengaturan situs berbentuk key-value (nilai disimpan sebagai JSON).
 * Dibaca lewat Pengaturan::ambil('kontak') dan di-cache sampai ada perubahan.
 */
class Pengaturan extends Model
{
    public const CACHE_KEY = 'pengaturan.semua';

    protected $table = 'pengaturan';

    protected $fillable = ['kunci', 'nilai'];

    protected function casts(): array
    {
        return ['nilai' => 'array'];
    }

    protected static function booted(): void
    {
        static::saved(fn () => BersihkanCacheSitus::jalankan());
        static::deleted(fn () => BersihkanCacheSitus::jalankan());
    }

    public static function ambil(string $kunci, mixed $default = null): mixed
    {
        try {
            $semua = Cache::rememberForever(self::CACHE_KEY, fn () => static::query()
                ->get(['kunci', 'nilai'])
                ->mapWithKeys(fn (self $p) => [$p->kunci => $p->nilai])
                ->all());
        } catch (\Throwable) {
            // Tabel belum ada (sebelum migrate) → pakai nilai bawaan
            return $default;
        }

        return $semua[$kunci] ?? $default;
    }

    public static function simpan(string $kunci, mixed $nilai): void
    {
        static::updateOrCreate(['kunci' => $kunci], ['nilai' => $nilai]);
    }
}
