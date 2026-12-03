<?php

namespace App\Filament\Resources\PengajuanLimbahResource\Pages;

use App\Filament\Resources\PengajuanLimbahResource;
use Filament\Resources\Pages\CreateRecord;

/**
 * Untuk mencatat pengajuan yang masuk lewat telepon/WA/email, bukan dari form website.
 */
class CreatePengajuanLimbah extends CreateRecord
{
    protected static string $resource = PengajuanLimbahResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('view', ['record' => $this->getRecord()]);
    }
}
