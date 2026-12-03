<?php

namespace App\Models;

use App\Enums\StatusPengajuan;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;

class PengajuanLimbah extends Model
{
    use SoftDeletes;

    protected $table = 'pengajuan_limbah';

    protected $fillable = [
        'kode',
        'nama_perusahaan',
        'nama_pic',
        'jabatan_pic',
        'telepon',
        'email',
        'alamat_penjemputan',
        'kawasan',
        'tanggal_diinginkan',
        'frekuensi',
        'catatan',
        'foto',
        'status',
        'jadwal_jemput',
        'catatan_internal',
        'ditangani_oleh',
        'sumber',
        'ip_address',
    ];

    protected function casts(): array
    {
        return [
            'status'             => StatusPengajuan::class,
            'foto'               => 'array',
            'tanggal_diinginkan' => 'date',
            'jadwal_jemput'      => 'date',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (self $pengajuan) {
            $pengajuan->kode ??= static::buatKode();
            $pengajuan->status ??= StatusPengajuan::Baru;
        });
    }

    /**
     * Kode berurutan per hari: PL-YYYYMMDD-0001.
     * Dihitung termasuk yang sudah dihapus (soft delete) supaya kode tidak pernah dipakai ulang.
     */
    public static function buatKode(): string
    {
        $prefix = 'PL-' . now()->format('Ymd') . '-';

        return DB::transaction(function () use ($prefix) {
            $terakhir = static::withTrashed()
                ->where('kode', 'like', $prefix . '%')
                ->lockForUpdate()
                ->max('kode');

            $urut = $terakhir ? ((int) substr($terakhir, -4)) + 1 : 1;

            return $prefix . str_pad((string) $urut, 4, '0', STR_PAD_LEFT);
        });
    }

    // ---------------------------------------------------------------- Relasi

    public function items(): HasMany
    {
        return $this->hasMany(PengajuanLimbahItem::class);
    }

    public function penanggungJawab(): BelongsTo
    {
        return $this->belongsTo(User::class, 'ditangani_oleh');
    }

    // ----------------------------------------------------------------- Scope

    public function scopeAktif(Builder $query): Builder
    {
        return $query->whereIn('status', StatusPengajuan::aktif());
    }

    // ---------------------------------------------------------------- Helper

    /** Nomor WA dalam format internasional (62…) untuk link wa.me. */
    public function getTeleponWaAttribute(): string
    {
        $digits = preg_replace('/\D+/', '', (string) $this->telepon);

        return match (true) {
            str_starts_with($digits, '62') => $digits,
            str_starts_with($digits, '0')  => '62' . substr($digits, 1),
            str_starts_with($digits, '8')  => '62' . $digits,
            default                        => $digits,
        };
    }

    public function getRingkasanLimbahAttribute(): string
    {
        return $this->items
            ->map(fn (PengajuanLimbahItem $item) => $item->ringkasan)
            ->implode('; ');
    }
}
