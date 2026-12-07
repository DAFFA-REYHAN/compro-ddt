<?php

namespace App\Support;

/**
 * URL aset dengan versi otomatis (?v=waktu file diubah).
 * Browser menyimpan CSS/JS selama 30 hari (lihat public/.htaccess); versi ini
 * memaksa browser mengunduh ulang setiap kali filenya berubah.
 *
 * Pemakaian di Blade: {{ \App\Support\Aset::url('assets/css/layanan.css') }}
 */
class Aset
{
    public static function url(string $path): string
    {
        $path = ltrim($path, '/');
        $file = public_path($path);

        return asset($path) . (is_file($file) ? '?v=' . filemtime($file) : '');
    }
}
