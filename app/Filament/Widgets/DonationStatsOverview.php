<?php

namespace App\Filament\Widgets;

use App\Models\Donation;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DonationStatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        // 1. Hitung total donasi sukses hari ini
        $donationsToday = Donation::where('status', 'success')
            ->whereDate('created_at', today())
            ->sum('amount');

        // 2. Hitung total donasi sukses bulan ini
        $donationsThisMonth = Donation::where('status', 'success')
            ->whereMonth('created_at', today()->month)
            ->whereYear('created_at', today()->year)
            ->sum('amount');

        // 3. Hitung jumlah donasi pending yang butuh verifikasi (transfer manual)
        // Kita asumsikan 'payment_url' null berarti transfer manual
        $pendingVerification = Donation::where('status', 'pending')
            ->whereNull('payment_url')
            ->count();

        return [
            Stat::make('Donasi Hari Ini', 'Rp ' . number_format($donationsToday))
                ->description('Total donasi sukses yang masuk hari ini')
                ->color('success'),
            Stat::make('Donasi Bulan Ini', 'Rp ' . number_format($donationsThisMonth))
                ->description('Total donasi sukses yang masuk bulan ini')
                ->color('success'),
            Stat::make('Perlu Verifikasi Manual', $pendingVerification)
                ->description('Jumlah donasi transfer manual yang menunggu konfirmasi')
                ->color('warning'),
        ];
    }
}
