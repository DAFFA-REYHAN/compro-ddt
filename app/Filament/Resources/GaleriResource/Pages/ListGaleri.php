<?php

namespace App\Filament\Resources\GaleriResource\Pages;

use App\Filament\Resources\GaleriResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListGaleri extends ListRecords
{
    protected static string $resource = GaleriResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('lihat_halaman')
                ->label(__('admin.galeri.aksi.lihat_halaman'))
                ->icon('heroicon-o-arrow-top-right-on-square')
                ->color('gray')
                ->url(route('gallery'), shouldOpenInNewTab: true),
            Actions\CreateAction::make(),
        ];
    }
}
