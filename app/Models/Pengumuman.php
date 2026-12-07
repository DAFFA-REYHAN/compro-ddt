<?php

namespace App\Models;

use App\Support\BersihkanCacheSitus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Pengumuman extends Model
{
    protected $table = 'pengumuman';

    protected $fillable = [
        'label',
        'nomor_surat',
        'tanggal_surat',
        'judul',
        'badge',
        'penerima',
        'pembuka',
        'perubahan',
        'catatan',
        'penanda_tangan',
        'tombol',
        'tampil_mulai',
        'tampil_sampai',
        'aktif',
    ];

    protected function casts(): array
    {
        return [
            'perubahan'     => 'array',
            'tombol'        => 'array',
            'tanggal_surat' => 'date',
            'tampil_mulai'  => 'date',
            'tampil_sampai' => 'date',
            'aktif'         => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::saved(fn () => BersihkanCacheSitus::jalankan());
        static::deleted(fn () => BersihkanCacheSitus::jalankan());
    }

    /** Aktif dan belum lewat tanggal selesai (tanggal mulai dicek lagi di browser karena beranda di-cache). */
    public function scopeBelumSelesai(Builder $query): Builder
    {
        return $query->where('aktif', true)
            ->where(fn (Builder $q) => $q->whereNull('tampil_sampai')->orWhereDate('tampil_sampai', '>=', today()));
    }

    /** Pengumuman yang dipasang sebagai popup di beranda (yang terbaru jika ada lebih dari satu). */
    public static function untukPopup(): ?self
    {
        try {
            return static::belumSelesai()
                ->orderByRaw('tampil_mulai is null')
                ->orderByDesc('tampil_mulai')
                ->latest('id')
                ->first();
        } catch (\Throwable) {
            return null;
        }
    }

    /** Status tayang untuk tampilan di admin. */
    public function status(): string
    {
        return match (true) {
            ! $this->aktif => 'nonaktif',
            $this->tampil_sampai && $this->tampil_sampai->lt(today()) => 'selesai',
            $this->tampil_mulai && $this->tampil_mulai->gt(today()) => 'terjadwal',
            default => 'tayang',
        };
    }

    /** Versi berubah setiap kali pengumuman diedit, supaya popup muncul lagi ke pengunjung. */
    public function versi(): string
    {
        return $this->id . '-' . $this->updated_at?->timestamp;
    }

    /** Teks dipecah per paragraf (baris kosong) → <p>…</p>, dengan **tebal** dan *miring*. */
    public static function paragraf(?string $teks): string
    {
        return collect(preg_split('/\R{2,}/', trim((string) $teks)))
            ->filter(fn ($p) => trim($p) !== '')
            ->map(fn ($p) => '<p>' . nl2br(static::teks(trim($p))) . '</p>')
            ->implode('');
    }

    /** Teks dengan **tebal** dan *miring*; HTML lain di-escape. */
    public static function teks(?string $teks): string
    {
        return $teks
            ? Str::inlineMarkdown($teks, ['html_input' => 'escape', 'allow_unsafe_links' => false])
            : '';
    }
}
