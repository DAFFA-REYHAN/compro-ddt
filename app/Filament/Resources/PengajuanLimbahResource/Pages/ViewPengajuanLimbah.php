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
                ->label('Chat WhatsApp')
                ->icon('heroicon-o-chat-bubble-left-right')
                ->color('success')
                ->url(fn (PengajuanLimbah $record) => 'https://wa.me/' . $record->telepon_wa . '?text=' . rawurlencode(
                    "Halo {$record->nama_pic}, kami dari PT Dwi Damar Tirta menindaklanjuti pengajuan limbah {$record->kode}."
                ), shouldOpenInNewTab: true),

            PengajuanLimbahResource::aksiUbahStatus(Actions\Action::class),

            Actions\EditAction::make(),
        ];
    }
}
