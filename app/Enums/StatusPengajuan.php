<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;

/**
 * Alur status pengajuan limbah, dari masuk sampai selesai diangkut.
 */
enum StatusPengajuan: string implements HasLabel, HasColor, HasIcon
{
    case Baru        = 'baru';
    case Dihubungi   = 'dihubungi';
    case Penawaran   = 'penawaran';
    case Dijadwalkan = 'dijadwalkan';
    case Selesai     = 'selesai';
    case Dibatalkan  = 'dibatalkan';

    public function getLabel(): string
    {
        return match ($this) {
            self::Baru        => 'Baru',
            self::Dihubungi   => 'Sudah dihubungi',
            self::Penawaran   => 'Penawaran dikirim',
            self::Dijadwalkan => 'Penjemputan dijadwalkan',
            self::Selesai     => 'Selesai',
            self::Dibatalkan  => 'Dibatalkan',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Baru        => 'danger',
            self::Dihubungi   => 'warning',
            self::Penawaran   => 'info',
            self::Dijadwalkan => 'primary',
            self::Selesai     => 'success',
            self::Dibatalkan  => 'gray',
        };
    }

    public function getIcon(): string
    {
        return match ($this) {
            self::Baru        => 'heroicon-o-inbox-arrow-down',
            self::Dihubungi   => 'heroicon-o-phone',
            self::Penawaran   => 'heroicon-o-document-text',
            self::Dijadwalkan => 'heroicon-o-calendar-days',
            self::Selesai     => 'heroicon-o-check-circle',
            self::Dibatalkan  => 'heroicon-o-x-circle',
        };
    }

    /** Status yang masih perlu ditindaklanjuti. */
    public static function aktif(): array
    {
        return [self::Baru, self::Dihubungi, self::Penawaran, self::Dijadwalkan];
    }
}
