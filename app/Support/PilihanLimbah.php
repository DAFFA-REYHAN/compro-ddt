<?php

namespace App\Support;

use Illuminate\Support\Facades\Lang;

/**
 * Pilihan frekuensi/satuan/kemasan dengan label sesuai bahasa aktif.
 * Kunci (yang disimpan di database) tetap dari config/pengajuan.php;
 * label diambil dari lang/{locale}/admin.php, jatuh ke label config bila belum diterjemahkan.
 */
class PilihanLimbah
{
    public static function frekuensi(): array
    {
        return static::terjemahkan('frekuensi');
    }

    public static function satuan(): array
    {
        return static::terjemahkan('satuan');
    }

    public static function kemasan(): array
    {
        return static::terjemahkan('kemasan');
    }

    /** Jenis limbah disimpan apa adanya (nama teknis), jadi label = nilai. */
    public static function jenisLimbah(): array
    {
        $daftar = config('pengajuan.jenis_limbah', []);

        return array_combine($daftar, $daftar);
    }

    public static function label(string $grup, ?string $kunci): ?string
    {
        if ($kunci === null || $kunci === '') {
            return null;
        }

        return static::terjemahkan($grup)[$kunci] ?? $kunci;
    }

    private static function terjemahkan(string $grup): array
    {
        return collect(config("pengajuan.{$grup}", []))
            ->mapWithKeys(fn (string $label, string $kunci) => [
                $kunci => Lang::has("admin.{$grup}.{$kunci}") ? __("admin.{$grup}.{$kunci}") : $label,
            ])
            ->all();
    }
}
