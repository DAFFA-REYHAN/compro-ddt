<?php

namespace App\Filament\Widgets;

use App\Enums\StatusPengajuan;
use App\Filament\Resources\PengajuanLimbahResource;
use App\Models\PengajuanLimbah;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

/** Ringkasan di dashboard /admin. */
class PengajuanStatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $baru        = PengajuanLimbah::where('status', StatusPengajuan::Baru)->count();
        $aktif       = PengajuanLimbah::aktif()->count();
        $bulanIni    = PengajuanLimbah::whereBetween('created_at', [now()->startOfMonth(), now()])->count();
        $bulanLalu   = PengajuanLimbah::whereBetween('created_at', [now()->subMonthNoOverflow()->startOfMonth(), now()->subMonthNoOverflow()->endOfMonth()])->count();
        $jemputMinggu = PengajuanLimbah::where('status', StatusPengajuan::Dijadwalkan)
            ->whereBetween('jadwal_jemput', [now()->startOfWeek(), now()->endOfWeek()])
            ->count();

        // Jumlah pengajuan per hari, 14 hari terakhir (untuk grafik mini).
        $tren = collect(range(13, 0))
            ->map(fn (int $hariLalu) => PengajuanLimbah::whereDate('created_at', now()->subDays($hariLalu))->count())
            ->all();

        $daftarUrl = PengajuanLimbahResource::getUrl('index');

        return [
            Stat::make('Pengajuan baru', $baru)
                ->description('Belum dihubungi')
                ->descriptionIcon('heroicon-m-inbox-arrow-down')
                ->color($baru > 0 ? 'danger' : 'success')
                ->url($daftarUrl . '?activeTab=baru'),

            Stat::make('Perlu ditindaklanjuti', $aktif)
                ->description('Baru, dihubungi, penawaran, dijadwalkan')
                ->color('warning')
                ->url($daftarUrl),

            Stat::make('Masuk bulan ini', $bulanIni)
                ->description($bulanLalu ? "Bulan lalu: {$bulanLalu}" : 'Bulan lalu: 0')
                ->descriptionIcon($bulanIni >= $bulanLalu ? 'heroicon-m-arrow-trending-up' : 'heroicon-m-arrow-trending-down')
                ->chart($tren)
                ->color('primary'),

            Stat::make('Penjemputan minggu ini', $jemputMinggu)
                ->descriptionIcon('heroicon-m-truck')
                ->description('Status dijadwalkan')
                ->color('info'),
        ];
    }
}
