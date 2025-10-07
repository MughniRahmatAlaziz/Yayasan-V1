<?php

namespace App\Filament\Widgets;

use App\Models\Donation;
use Filament\Widgets\ChartWidget;
use Flowframe\Trend\Trend;
use Flowframe\Trend\TrendValue;
use Carbon\Carbon;

class DonationChart extends ChartWidget
{
    protected static ?string $heading = 'Tren Donasi 30 Hari Terakhir';
    protected static ?int $sort = 2;

    protected int | string | array $columnSpan = 'full';


    protected function getData(): array
    {
        $query = Donation::where('status', 'success');

        $data = Trend::query($query)
            ->between(
                start: now()->subDays(30),
                end: now(),
            )
            ->perDay()
            ->sum('amount');

        // Format tanggal lebih clean: "05 Oct"
        $labels = $data->map(
            fn(TrendValue $value) => Carbon::parse($value->date)->format('d M')
        );

        return [
            'datasets' => [
                [
                    'label' => 'Donasi Sukses',
                    'data' => $data->map(fn(TrendValue $value) => $value->aggregate),
                    'backgroundColor' => 'rgba(56, 189, 248, 0.2)',   // Biru lembut
                    'borderColor' => 'rgb(56, 189, 248)',              // Biru elegan
                    'borderWidth' => 3,
                    'tension' => 0.4,                                  // Lengkung halus
                    'fill' => true,
                    'pointRadius' => 4,
                    'pointBackgroundColor' => 'rgb(56, 189, 248)',
                    'pointHoverRadius' => 6,
                    'pointHoverBackgroundColor' => 'rgb(16, 185, 129)', // Hijau saat hover
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'legend' => [
                    'display' => true,
                    'labels' => [
                        'color' => '#374151', // Abu gelap
                        'font' => [
                            'weight' => '600',
                        ],
                    ],
                ],
                'tooltip' => [
                    'enabled' => true,
                    'backgroundColor' => 'rgba(17, 24, 39, 0.9)', // Gelap transparan
                    'titleColor' => '#fff',
                    'bodyColor' => '#d1d5db',
                    'cornerRadius' => 6,
                ],
            ],
            'scales' => [
                'y' => [
                    'beginAtZero' => true,
                    'grid' => ['color' => 'rgba(229, 231, 235, 0.4)'],
                    'ticks' => ['color' => '#6b7280'],
                ],
                'x' => [
                    'grid' => ['display' => false],
                    'ticks' => ['color' => '#6b7280'],
                ],
            ],
        ];
    }
}
