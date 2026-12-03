<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PengajuanLimbahItem extends Model
{
    protected $table = 'pengajuan_limbah_items';

    protected $fillable = [
        'jenis_limbah',
        'keterangan',
        'perkiraan_volume',
        'satuan',
        'kemasan',
    ];

    protected function casts(): array
    {
        return [
            'perkiraan_volume' => 'decimal:2',
        ];
    }

    public function pengajuan(): BelongsTo
    {
        return $this->belongsTo(PengajuanLimbah::class, 'pengajuan_limbah_id');
    }

    public function getSatuanLabelAttribute(): string
    {
        return config("pengajuan.satuan.{$this->satuan}", (string) $this->satuan);
    }

    public function getKemasanLabelAttribute(): ?string
    {
        return $this->kemasan ? config("pengajuan.kemasan.{$this->kemasan}", $this->kemasan) : null;
    }

    /** Contoh: "Oli bekas (used oil) – 200 Liter (Drum)" */
    public function getRingkasanAttribute(): string
    {
        $volume = rtrim(rtrim(number_format((float) $this->perkiraan_volume, 2, ',', '.'), '0'), ',');
        $teks = "{$this->jenis_limbah} – {$volume} {$this->satuan_label}";

        return $this->kemasan_label ? "{$teks} ({$this->kemasan_label})" : $teks;
    }
}
