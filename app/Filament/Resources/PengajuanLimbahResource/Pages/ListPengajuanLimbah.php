<?php

namespace App\Filament\Resources\PengajuanLimbahResource\Pages;

use App\Enums\StatusPengajuan;
use App\Filament\Resources\PengajuanLimbahResource;
use App\Models\PengajuanLimbah;
use Filament\Actions;
use Filament\Resources\Components\Tab;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Database\Eloquent\Builder;

class ListPengajuanLimbah extends ListRecords
{
    protected static string $resource = PengajuanLimbahResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()->label(__('admin.pengajuan.aksi.catat_manual')),
        ];
    }

    /** Tab cepat di atas tabel. */
    public function getTabs(): array
    {
        return [
            'aktif' => Tab::make(__('admin.pengajuan.tab.aktif'))
                ->icon('heroicon-o-bolt')
                ->badge(fn () => PengajuanLimbah::aktif()->count())
                ->modifyQueryUsing(fn (Builder $query) => $query->aktif()),
            'baru' => Tab::make(__('admin.pengajuan.tab.baru'))
                ->badge(fn () => PengajuanLimbah::where('status', StatusPengajuan::Baru)->count())
                ->badgeColor('danger')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', StatusPengajuan::Baru)),
            'dijadwalkan' => Tab::make(__('admin.pengajuan.tab.dijadwalkan'))
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', StatusPengajuan::Dijadwalkan)),
            'semua' => Tab::make(__('admin.pengajuan.tab.semua')),
        ];
    }

    public function getDefaultActiveTab(): string|int|null
    {
        return 'aktif';
    }
}
