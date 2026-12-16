<?php

namespace App\Filament\Pages;

use App\Models\BreakingNews;
use App\Models\BroadcastLog;
use App\Models\BroadcastSetting;
use App\Models\MediaAsset;
use App\Models\PlayoutItem;
use App\Models\PlayoutPlaylist;
use App\Services\BroadcastScheduleService;
use Carbon\Carbon;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

class ControlRoom extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-tv';

    protected static ?string $navigationGroup = 'Control Room & Playout';

    protected static ?string $navigationLabel = 'Control Room (Auto Playout)';

    protected static ?string $title = 'NUSA TV Indonesia – Auto Playout Control Room';

    protected static ?int $navigationSort = 1;

    protected static string $view = 'filament.pages.control-room';

    public string $breakingInput = '';

    public function getViewData(): array
    {
        $service = app(BroadcastScheduleService::class);
        $live = $service->getLiveStatus();
        $playlist = $service->getActivePlayoutPlaylist();
        $recentLogs = BroadcastLog::query()->latest('logged_at')->limit(8)->get();

        $items = $playlist ? $playlist->items : collect();
        $playingItem = $items->firstWhere('status', 'playing');
        $nextItem = $items->firstWhere('status', 'next');

        return [
            'live' => $live,
            'playlist' => $playlist,
            'items' => $items,
            'playingItem' => $playingItem,
            'nextItem' => $nextItem,
            'currentPlayoutItem' => $live['current_playout_item'] ?? null,
            'recentLogs' => $recentLogs,
            'playoutLoop' => BroadcastSetting::getValue('playout_loop', '1') === '1',
            'srtHost' => BroadcastSetting::getValue('vps_srt_host', '0.0.0.0'),
            'srtPort' => BroadcastSetting::getValue('vps_srt_port', '10000'),
            'srtLatency' => BroadcastSetting::getValue('vps_srt_latency_ms', '250'),
            'rtmpEndpoint' => BroadcastSetting::getValue('nginx_rtmp_endpoint', 'rtmp://live.detikambon.com/live/nusatv'),
            'lastHeartbeat' => BroadcastSetting::getValue('vps_last_heartbeat'),
            'apiToken' => env('PLAYOUT_API_TOKEN', 'nusatv-ambon-playout-2026'),
        ];
    }

    public function togglePlayPause(): void
    {
        $current = BroadcastSetting::getValue('playout_status', 'PLAY');
        $next = $current === 'PLAY' ? 'PAUSED' : 'PLAY';
        BroadcastSetting::setValue('playout_status', $next, 'playout');

        if ($next === 'PLAY') {
            BroadcastSetting::setValue('emergency_live', '0', 'playout');
        }

        BroadcastLog::query()->create([
            'event_type' => $next === 'PLAY' ? 'playout_start' : 'manual_override',
            'program_name' => 'Master Control Room',
            'mode' => BroadcastSetting::getValue('playout_mode', 'AUTO'),
            'status' => $next,
            'operator_name' => auth()->user()?->name ?? 'Operator MCR',
            'message' => "Status siaran Auto Playout diubah menjadi {$next}.",
            'logged_at' => Carbon::now('Asia/Jayapura'),
        ]);

        Notification::make()
            ->title("Status Siaran: {$next}")
            ->success()
            ->send();
    }

    public function toggleMode(): void
    {
        $current = BroadcastSetting::getValue('playout_mode', 'AUTO');
        $next = $current === 'AUTO' ? 'MANUAL' : 'AUTO';
        BroadcastSetting::setValue('playout_mode', $next, 'playout');

        $playlist = app(BroadcastScheduleService::class)->getActivePlayoutPlaylist();
        $playlist?->update(['mode' => strtolower($next)]);

        BroadcastLog::query()->create([
            'event_type' => 'manual_override',
            'program_name' => 'Mode Playout',
            'mode' => $next,
            'status' => 'OK',
            'operator_name' => auth()->user()?->name ?? 'Operator MCR',
            'message' => "Mode kendali siaran dialihkan ke {$next}.",
            'logged_at' => Carbon::now('Asia/Jayapura'),
        ]);

        Notification::make()
            ->title("Mode Auto Playout dialihkan ke {$next}")
            ->info()
            ->send();
    }

    public function toggleLoop(): void
    {
        $current = BroadcastSetting::getValue('playout_loop', '1') === '1';
        $next = ! $current;
        BroadcastSetting::setValue('playout_loop', $next ? '1' : '0', 'playout');

        $playlist = app(BroadcastScheduleService::class)->getActivePlayoutPlaylist();
        $playlist?->update(['is_loop' => $next]);

        Notification::make()
            ->title($next ? 'Loop Playlist 24 Jam Aktif' : 'Loop Playlist Dinonaktifkan')
            ->success()
            ->send();
    }

    public function toggleEmergencyLive(): void
    {
        $current = BroadcastSetting::getValue('emergency_live', '0') === '1';
        $next = ! $current;
        BroadcastSetting::setValue('emergency_live', $next ? '1' : '0', 'playout');

        BroadcastLog::query()->create([
            'event_type' => 'emergency_live',
            'program_name' => $next ? 'SIARAN LANGSUNG STUDIO (EMERGENCY LIVE)' : 'Kembali ke Auto Playout',
            'mode' => $next ? 'LIVE STUDIO' : BroadcastSetting::getValue('playout_mode', 'AUTO'),
            'status' => $next ? 'ON AIR' : 'NORMAL',
            'operator_name' => auth()->user()?->name ?? 'Operator MCR',
            'message' => $next
                ? 'EMERGENCY LIVE diaktifkan! Input studio vMix diprioritaskan menggantikan playlist otomatis.'
                : 'Emergency Live selesai. Siaran kembali ke jadwal Auto Playout 24 jam.',
            'logged_at' => Carbon::now('Asia/Jayapura'),
        ]);

        Notification::make()
            ->title($next ? 'EMERGENCY LIVE STUDIO DIAKTIFKAN' : 'Kembali ke Auto Playout Normal')
            ->color($next ? 'warning' : 'success')
            ->send();
    }

    public function forceNextProgram(): void
    {
        $playlist = app(BroadcastScheduleService::class)->getActivePlayoutPlaylist();
        if (! $playlist || $playlist->items->isEmpty()) {
            return;
        }

        $items = $playlist->items->values();
        $playingIdx = $items->search(fn (PlayoutItem $i) => $i->status === 'playing');
        $now = Carbon::now('Asia/Jayapura');

        if ($playingIdx !== false) {
            $items[$playingIdx]->update(['status' => 'completed', 'actual_ended_at' => $now]);
            $nextIdx = ($playingIdx + 1) % $items->count();
        } else {
            $nextIdx = 0;
        }

        $nextAfterIdx = ($nextIdx + 1) % $items->count();

        // Reset old 'next' markers
        PlayoutItem::query()
            ->where('playout_playlist_id', $playlist->id)
            ->where('status', 'next')
            ->update(['status' => 'waiting']);

        $newPlaying = $items[$nextIdx];
        $newPlaying->update(['status' => 'playing', 'actual_started_at' => $now]);

        if ($nextAfterIdx !== $nextIdx) {
            $items[$nextAfterIdx]->update(['status' => 'next']);
        }

        // Beralih ke mode MANUAL agar perubahan Auto Next langsung terbaca di halaman utama website
        BroadcastSetting::setValue('playout_mode', 'MANUAL', 'playout');
        $playlist->update(['mode' => 'manual']);

        BroadcastLog::query()->create([
            'event_type' => 'auto_next',
            'program_name' => $newPlaying->title,
            'mode' => BroadcastSetting::getValue('playout_mode', 'AUTO'),
            'status' => 'PLAYING',
            'operator_name' => auth()->user()?->name ?? 'Operator MCR',
            'message' => "Transisi Auto Next berhasil ke program: {$newPlaying->title}.",
            'logged_at' => $now,
        ]);

        Notification::make()
            ->title("Berpindah ke: {$newPlaying->title}")
            ->success()
            ->send();
    }

    public function insertCommercialBreak(): void
    {
        $playlist = app(BroadcastScheduleService::class)->getActivePlayoutPlaylist();
        if (! $playlist) {
            return;
        }

        $adAsset = MediaAsset::query()->where('asset_type', 'commercial')->first();
        $now = Carbon::now('Asia/Jayapura');
        $playing = $playlist->items->firstWhere('status', 'playing');
        $insertOrder = ($playing?->sort_order ?? 1) + 1;

        PlayoutItem::query()
            ->where('playout_playlist_id', $playlist->id)
            ->where('sort_order', '>=', $insertOrder)
            ->increment('sort_order');

        PlayoutItem::query()->create([
            'playout_playlist_id' => $playlist->id,
            'media_asset_id' => $adAsset?->id,
            'title' => $adAsset?->title ?? 'Commercial Break — Spot Promosi Maluku',
            'item_type' => 'commercial',
            'scheduled_start' => $now->copy()->addMinute()->format('H:i:00'),
            'scheduled_end' => $now->copy()->addMinutes(2)->format('H:i:00'),
            'duration_seconds' => $adAsset?->duration_seconds ?? 60,
            'sort_order' => $insertOrder,
            'status' => 'next',
        ]);

        BroadcastLog::query()->create([
            'event_type' => 'commercial_break',
            'program_name' => 'Commercial Break (60 dtk)',
            'mode' => BroadcastSetting::getValue('playout_mode', 'AUTO'),
            'status' => 'QUEUED',
            'operator_name' => auth()->user()?->name ?? 'Operator MCR',
            'message' => 'Spot iklan / Commercial Break disisipkan tepat setelah segmen berjalan.',
            'logged_at' => $now,
        ]);

        Notification::make()
            ->title('Commercial Break disisipkan ke antrean berikutnya')
            ->success()
            ->send();
    }

    public function pushBreakingNews(): void
    {
        $text = trim($this->breakingInput);
        if ($text === '') {
            Notification::make()->title('Isi teks Breaking News terlebih dahulu')->warning()->send();
            return;
        }

        BreakingNews::query()->create([
            'label' => 'BREAKING NEWS',
            'content' => $text,
            'link_url' => '/live',
            'priority' => 200,
            'is_active' => true,
        ]);

        BroadcastLog::query()->create([
            'event_type' => 'breaking_insert',
            'program_name' => 'BREAKING NEWS TICKER',
            'mode' => 'LIVE OVERLAY',
            'status' => 'ON AIR',
            'operator_name' => auth()->user()?->name ?? 'Operator MCR',
            'message' => "Breaking News ditayangkan: {$text}",
            'logged_at' => Carbon::now('Asia/Jayapura'),
        ]);

        $this->breakingInput = '';

        Notification::make()
            ->title('Breaking News langsung tayang di portal & ticker!')
            ->danger()
            ->send();
    }

    public function syncFromSchedule(): void
    {
        $service = app(BroadcastScheduleService::class);
        $live = $service->getLiveStatus();
        $now = $live['now_wit'];

        $playlist = PlayoutPlaylist::query()->updateOrCreate(
            ['broadcast_date' => $now->toDateString()],
            [
                'name' => 'Rundown Otomatis 24 Jam — ' . $now->translatedFormat('l, d M Y') . ' (WIT)',
                'mode' => strtolower(BroadcastSetting::getValue('playout_mode', 'AUTO')),
                'is_loop' => BroadcastSetting::getValue('playout_loop', '1') === '1',
                'is_active' => true,
                'status' => 'playing',
            ]
        );

        PlayoutPlaylist::query()->where('id', '!=', $playlist->id)->update(['is_active' => false]);
        $playlist->items()->delete();

        $sourceSchedule = $live['broadcast_schedule'] ?? $live['schedule'];

        foreach ($sourceSchedule as $idx => $row) {
            $slot = $row['slot'];
            $statusMap = [
                'on_air' => 'playing',
                'next' => 'next',
                'completed' => 'completed',
                'waiting' => 'waiting',
            ];
            $asset = MediaAsset::query()->where('tv_program_id', $slot->tv_program_id)->first();

            PlayoutItem::query()->create([
                'playout_playlist_id' => $playlist->id,
                'media_asset_id' => $asset?->id,
                'tv_program_id' => $slot->tv_program_id,
                'title' => $slot->program_name,
                'item_type' => 'program',
                'scheduled_start' => $slot->start_time,
                'scheduled_end' => $slot->end_time,
                'duration_seconds' => max(1800, ($row['end_bm'] - $row['start_bm']) * 60),
                'sort_order' => $idx + 1,
                'status' => $statusMap[$row['status']] ?? 'waiting',
                'actual_started_at' => $row['status'] === 'on_air' ? $now : null,
            ]);
        }

        BroadcastLog::query()->create([
            'event_type' => 'program_change',
            'program_name' => 'Sinkronisasi Jadwal 24 Jam',
            'mode' => 'AUTO',
            'status' => 'SYNCED',
            'operator_name' => auth()->user()?->name ?? 'Operator MCR',
            'message' => 'Playlist Auto Playout disinkronkan ulang dengan Jadwal Siaran 24 Jam WIT hari ini.',
            'logged_at' => $now,
        ]);

        Notification::make()
            ->title('Playlist Auto Playout disinkronkan dengan Jadwal 24 Jam WIT!')
            ->success()
            ->send();
    }
}
