<?php

namespace App\Filament\Widgets;

use App\Models\PageVisit;
use Carbon\Carbon;
use Filament\Widgets\ChartWidget;

class VisitorTrafficChart extends ChartWidget
{
    protected static ?string $heading = 'Statistik Pengunjung Portal & Live Streaming (7 Hari Terakhir)';

    protected static ?int $sort = 2;

    protected static ?string $pollingInterval = '10s';

    protected int|string|array $columnSpan = 'full';

    protected function getData(): array
    {
        $labels = [];
        $totals = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now('Asia/Jayapura')->subDays($i);
            $labels[] = $date->translatedFormat('d M');
            $totals[] = (int) PageVisit::query()
                ->whereDate('visit_date', $date->toDateString())
                ->sum('views_count');
        }

        return [
            'datasets' => [
                [
                    'label' => 'Pengunjung Harian',
                    'data' => $totals,
                    'borderColor' => '#ef4444',
                    'backgroundColor' => 'rgba(239, 68, 68, 0.16)',
                    'fill' => true,
                    'tension' => 0.35,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
