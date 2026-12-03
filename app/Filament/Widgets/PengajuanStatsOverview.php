<?php

namespace App\Filament\Widgets;

use App\Enums\StatusPengajuan;
use App\Filament\Resources\PengajuanLimbahResource;
use App\Models\PengajuanLimbah;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

/** Ringkasan di dashboard /admin. Teks: lang/{id,en}/admin.php → widget. */
class PengajuanStatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $baru         = PengajuanLimbah::where('status', StatusPengajuan::Baru)->count();
        $aktif        = PengajuanLimbah::aktif()->count();
        $bulanIni     = PengajuanLimbah::whereBetween('created_at', [now()->startOfMonth(), now()])->count();
        $bulanLalu    = PengajuanLimbah::whereBetween('created_at', [now()->subMonthNoOverflow()->startOfMonth(), now()->subMonthNoOverflow()->endOfMonth()])->count();
        $jemputMinggu = PengajuanLimbah::where('status', StatusPengajuan::Dijadwalkan)
            ->whereBetween('jadwal_jemput', [now()->startOfWeek(), now()->endOfWeek()])
            ->count();

        // Jumlah pengajuan per hari, 14 hari terakhir (grafik mini).
        $tren = collect(range(13, 0))
            ->map(fn (int $hariLalu) => PengajuanLimbah::whereDate('created_at', now()->subDays($hariLalu))->count())
            ->all();

        $daftarUrl = PengajuanLimbahResource::getUrl('index');

        return [
            Stat::make(__('admin.widget.baru'), $baru)
                ->description(__('admin.widget.baru_desc'))
                ->descriptionIcon('heroicon-m-inbox-arrow-down')
                ->color($baru > 0 ? 'danger' : 'success')
                ->url($daftarUrl . '?activeTab=baru'),

            Stat::make(__('admin.widget.aktif'), $aktif)
                ->description(__('admin.widget.aktif_desc'))
                ->color('warning')
                ->url($daftarUrl),

            Stat::make(__('admin.widget.bulan_ini'), $bulanIni)
                ->description(__('admin.widget.bulan_lalu', ['jumlah' => $bulanLalu]))
                ->descriptionIcon($bulanIni >= $bulanLalu ? 'heroicon-m-arrow-trending-up' : 'heroicon-m-arrow-trending-down')
                ->chart($tren)
                ->color('primary'),

            Stat::make(__('admin.widget.jemput_minggu'), $jemputMinggu)
                ->description(__('admin.widget.jemput_minggu_desc'))
                ->descriptionIcon('heroicon-m-truck')
                ->color('info'),
        ];
    }
}
