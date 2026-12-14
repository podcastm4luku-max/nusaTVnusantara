<?php

namespace App\Filament\Widgets;

use App\Models\BroadcastSetting;
use App\Models\NewsArticle;
use App\Models\PageVisit;
use App\Models\TvProgram;
use App\Models\Video;
use App\Services\BroadcastScheduleService;
use Carbon\Carbon;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class BroadcastOverviewStats extends BaseWidget
{
    protected static ?int $sort = 1;

    protected static ?string $pollingInterval = '5s';

    protected function getStats(): array
    {
        $service = app(BroadcastScheduleService::class);
        $live = $service->getLiveStatus();
        $totalVisits = (int) PageVisit::query()->sum('views_count');
        $todayVisits = (int) PageVisit::query()
            ->whereDate('visit_date', Carbon::now('Asia/Jayapura')->toDateString())
            ->sum('views_count');
        $articleViews = (int) NewsArticle::query()->sum('views');
        $videoViews = (int) Video::query()->sum('views');
        $onAirName = $live['on_air']?->program_name ?? 'Siaran Reguler 24 Jam';
        $statusLabel = $live['playout_status'] . ' • ' . $live['playout_mode'];

        return [
            Stat::make('Status Auto Playout', $statusLabel)
                ->description('ON AIR: ' . $onAirName . ' (' . $live['now_wit']->format('H:i') . ' WIT)')
                ->descriptionIcon('heroicon-m-signal')
                ->color($live['emergency_live'] ? 'warning' : ($live['playout_status'] === 'PLAY' ? 'success' : 'danger')),

            Stat::make('Total Kunjungan Portal', number_format($totalVisits))
                ->description('Hari ini: ' . number_format($todayVisits) . ' • ' . number_format($articleViews) . ' berita • ' . number_format($videoViews) . ' VOD')
                ->descriptionIcon('heroicon-m-eye')
                ->color('info'),

            Stat::make('Berita & Program TV', NewsArticle::query()->count() . ' Berita / ' . TvProgram::query()->count() . ' Program')
                ->description('Tayangan VOD aktif: ' . Video::query()->count() . ' video')
                ->descriptionIcon('heroicon-m-newspaper')
                ->color('primary'),

            Stat::make('Sumber Live Streaming', BroadcastSetting::getValue('live_stream_source_label', 'live.detikambon.com'))
                ->description('SRT Port :' . BroadcastSetting::getValue('vps_srt_port', '10000') . ' • Nginx RTMP Ready')
                ->descriptionIcon('heroicon-m-tv')
                ->color('success'),
        ];
    }
}
