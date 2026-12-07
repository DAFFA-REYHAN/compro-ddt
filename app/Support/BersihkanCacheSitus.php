<?php

namespace App\Support;

use App\Models\Pengaturan;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;

/**
 * Dipanggil setiap kali pengaturan/pengumuman diubah dari admin,
 * supaya perubahan langsung terlihat di website (cache data + page-cache HTML).
 */
class BersihkanCacheSitus
{
    public static function jalankan(): void
    {
        Cache::forget(Pengaturan::CACHE_KEY);
        Kontak::lupakan();

        try {
            Artisan::call('page-cache:clear');
        } catch (\Throwable $e) {
            report($e);
        }
    }
}
