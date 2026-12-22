<?php

namespace App\Models;

use App\Support\BersihkanCacheSitus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

/**
 * Foto/video di halaman Galeri. Dikelola dari admin: Website → Galeri.
 * File disimpan di public/uploads/galeri (disk "publik"), jadi tidak butuh storage:link.
 */
class Galeri extends Model
{
    public const KATEGORI = ['pengangkutan', 'bongkar', 'penyimpanan', 'pengiriman', 'lainnya'];
    public const EKSTENSI_VIDEO = ['mp4', 'webm', 'mov', 'm4v'];

    protected $table = 'galeri';

    protected $fillable = [
        'file', 'kategori', 'judul', 'judul_en', 'deskripsi', 'deskripsi_en',
        'lokasi', 'lokasi_en', 'tahun', 'urutan', 'aktif',
    ];

    protected function casts(): array
    {
        return ['aktif' => 'boolean', 'urutan' => 'integer'];
    }

    protected static function booted(): void
    {
        static::creating(function (self $g) {
            if (! $g->urutan) {
                $g->urutan = (int) static::max('urutan') + 1;
            }
        });

        // Hapus file lama saat diganti / dihapus (hanya file hasil upload, bukan aset bawaan)
        static::updated(function (self $g) {
            if ($g->wasChanged('file')) {
                static::hapusFile($g->getOriginal('file'));
            }
        });
        static::deleted(fn (self $g) => static::hapusFile($g->file));

        static::saved(fn () => BersihkanCacheSitus::jalankan());
        static::deleted(fn () => BersihkanCacheSitus::jalankan());
    }

    protected static function hapusFile(?string $path): void
    {
        if ($path && str_starts_with($path, 'uploads/')) {
            Storage::disk('publik')->delete($path);
        }
    }

    public function scopeTampil(Builder $q): Builder
    {
        return $q->where('aktif', true)->orderBy('urutan')->orderByDesc('id');
    }

    public function isVideo(): bool
    {
        return in_array(strtolower(pathinfo($this->file, PATHINFO_EXTENSION)), self::EKSTENSI_VIDEO, true);
    }

    public function url(): string
    {
        $file = public_path($this->file);
        $v = is_file($file) ? '?v=' . filemtime($file) : '';

        return asset(str_replace(' ', '%20', $this->file)) . $v;
    }

    /** Kolom sesuai bahasa aktif (versi EN dipakai bila diisi). */
    public function teks(string $kolom): ?string
    {
        if (app()->getLocale() === 'en' && filled($this->{$kolom . '_en'})) {
            return $this->{$kolom . '_en'};
        }

        return $this->{$kolom};
    }
}
