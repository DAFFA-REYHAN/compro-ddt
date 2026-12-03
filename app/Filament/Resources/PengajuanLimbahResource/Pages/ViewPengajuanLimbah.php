<?php

namespace App\Filament\Resources\PengajuanLimbahResource\Pages;

use App\Filament\Resources\PengajuanLimbahResource;
use App\Models\PengajuanLimbah;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewPengajuanLimbah extends ViewRecord
{
    protected static string $resource = PengajuanLimbahResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('whatsapp')
                ->label(__('admin.pengajuan.aksi.whatsapp'))
                ->icon('heroicon-o-chat-bubble-left-right')
                ->color('success')
                ->url(fn (PengajuanLimbah $record) => 'https://wa.me/' . $record->telepon_wa . '?text=' . rawurlencode(
                    __('admin.pengajuan.aksi.pesan_wa', ['nama' => $record->nama_pic, 'kode' => $record->kode])
                ), shouldOpenInNewTab: true),

            PengajuanLimbahResource::aksiUbahStatus(Actions\Action::class),

            Actions\EditAction::make(),
        ];
    }
}
