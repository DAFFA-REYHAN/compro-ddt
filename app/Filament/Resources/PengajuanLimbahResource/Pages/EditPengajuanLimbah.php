<?php

namespace App\Filament\Resources\PengajuanLimbahResource\Pages;

use App\Filament\Resources\PengajuanLimbahResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPengajuanLimbah extends EditRecord
{
    protected static string $resource = PengajuanLimbahResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('view', ['record' => $this->getRecord()]);
    }
}
