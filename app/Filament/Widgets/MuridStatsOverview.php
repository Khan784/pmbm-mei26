<?php

namespace App\Filament\Widgets;

use App\Models\MuridBaru;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class MuridStatsOverview extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $total       = MuridBaru::count();
        $diterima    = MuridBaru::where('status', 'Diterima')->count();
        $pending     = MuridBaru::where('status', 'Pending')->count();
        $ditolak     = MuridBaru::where('status', 'Ditolak')->count();
        $laki        = MuridBaru::where('jenis_kelamin', 'Laki-laki')->count();
        $perempuan   = MuridBaru::where('jenis_kelamin', 'Perempuan')->count();
        $hariIni     = MuridBaru::whereDate('created_at', today())->count();

        return [
            Stat::make('Total Murid Terdaftar', $total)
                ->description('Seluruh pendaftar')
                ->descriptionIcon('heroicon-m-user-group')
                ->color('primary'),

            Stat::make('Diterima', $diterima)
                ->description('Murid yang diterima')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('success'),

            Stat::make('Pending', $pending)
                ->description('Menunggu verifikasi')
                ->descriptionIcon('heroicon-m-clock')
                ->color('warning'),

            Stat::make('Ditolak', $ditolak)
                ->description('Tidak memenuhi syarat')
                ->descriptionIcon('heroicon-m-x-circle')
                ->color('danger'),

            Stat::make('Laki-laki', $laki)
                ->description('Murid laki-laki')
                ->descriptionIcon('heroicon-m-user')
                ->color('info'),

            Stat::make('Perempuan', $perempuan)
                ->description('Murid perempuan')
                ->descriptionIcon('heroicon-m-user')
                ->color('pink'),

            Stat::make('Daftar Hari Ini', $hariIni)
                ->description('Pendaftar baru hari ini')
                ->descriptionIcon('heroicon-m-calendar-days')
                ->color('gray'),
        ];
    }
}
