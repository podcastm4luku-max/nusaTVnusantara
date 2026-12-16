<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BreakingNews;
use App\Models\BroadcastLog;
use App\Models\BroadcastSetting;
use App\Models\PlayoutItem;
use App\Services\BroadcastScheduleService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class PlayoutApiController extends Controller
{
    public function __construct(
        protected BroadcastScheduleService $scheduleService
    ) {}

    protected function authorizePlayout(Request $request): ?JsonResponse
    {
        $expected = env('PLAYOUT_API_TOKEN', 'nusatv-ambon-playout-2026');
        $provided = $request->header('X-Playout-Token') ?? $request->query('token');

        if (! $provided || ! hash_equals((string) $expected, (string) $provided)) {
            return response()->json([
                'ok' => false,
                'message' => 'Unauthorized playout token. Provide X-Playout-Token header.',
            ], 401);
        }

        return null;
    }

    public function publicLiveStatus(): JsonResponse
    {
        $live = $this->scheduleService->getLiveStatus();
        $breaking = BreakingNews::query()->active()->limit(10)->get(['id', 'label', 'content', 'link_url']);
        $playlist = $live['active_playlist'] ?? null;

        $lastHeartbeat = BroadcastSetting::getValue('vps_last_heartbeat');
        $encoderOnline = false;
        if ($lastHeartbeat) {
            try {
                $encoderOnline = Carbon::parse($lastHeartbeat)->diffInSeconds(Carbon::now('Asia/Jayapura')) <= 120;
            } catch (\Throwable) {
                $encoderOnline = false;
            }
        }

        return response()->json([
            'station' => BroadcastSetting::getValue('station_name', 'NUSA TV Indonesia'),
            'subtitle' => BroadcastSetting::getValue('station_subtitle', 'Media Digital Detik Ambon'),
            'tagline' => BroadcastSetting::getValue('station_tagline', 'INFORMASI • INSPIRASI • SUARA MALUKU'),
            'timezone' => 'WIT (Asia/Jayapura)',
            'server_epoch' => $live['now_wit']->timestamp,
            'server_time_wit' => $live['now_wit']->format('H:i:s'),
            'server_date_wit' => $live['now_wit']->translatedFormat('l, d F Y'),
            'encoder_online' => $encoderOnline,
            'live_url' => $live['live_url'],
            'live_hls_url' => BroadcastSetting::getValue('live_hls_url', 'https://stream.detikambon.com/hls/live/ch1-live-2026.m3u8'),
            'live_stream_key' => BroadcastSetting::getValue('live_stream_key', 'ch1-live-2026'),
            'playout_status' => $live['playout_status'],
            'playout_mode' => $live['playout_mode'],
            'playout_loop' => $live['playout_loop'] ?? true,
            'emergency_live' => $live['emergency_live'],
            'playout_playlist' => $playlist ? [
                'id' => $playlist->id,
                'name' => $playlist->name,
                'broadcast_date' => $playlist->broadcast_date?->toDateString(),
                'mode' => $playlist->mode,
                'is_loop' => $playlist->is_loop,
                'status' => $playlist->status,
            ] : null,
            'current_playout_item' => $live['current_playout_item'] ?? null,
            'next_playout_item' => $live['next_playout_item'] ?? null,
            'on_air' => $live['on_air'] ? [
                'program_name' => $live['on_air']->program_name,
                'time_range' => $live['on_air']->time_range_label,
                'episode_title' => $live['on_air']->episode_title,
                'notes' => $live['on_air']->notes,
                'has_video' => (bool) ($live['on_air']->has_video ?? false),
            ] : null,
            'next_up' => $live['next_up'] ? [
                'program_name' => $live['next_up']->program_name,
                'time_range' => $live['next_up']->time_range_label,
                'has_video' => (bool) ($live['next_up']->has_video ?? false),
            ] : null,
            'schedule' => $live['schedule']->map(fn (array $row) => [
                'id' => $row['slot']->id,
                'program_name' => $row['slot']->program_name,
                'time_range' => $row['slot']->time_range_label,
                'status' => $row['status'],
                'has_video' => (bool) ($row['slot']->has_video ?? false),
                'item_type' => $row['slot']->item_type ?? 'program',
            ])->values(),
            'breaking_news' => $breaking,
        ]);
    }

    public function status(Request $request): JsonResponse
    {
        if ($err = $this->authorizePlayout($request)) {
            return $err;
        }

        $live = $this->scheduleService->getLiveStatus();
        $playlist = $this->scheduleService->getActivePlayoutPlaylist();

        return response()->json([
            'ok' => true,
            'station' => BroadcastSetting::getValue('station_name', 'NUSA TV Indonesia'),
            'now_wit' => $live['now_wit']->toIso8601String(),
            'playout_status' => BroadcastSetting::getValue('playout_status', 'PLAY'),
            'playout_mode' => BroadcastSetting::getValue('playout_mode', 'AUTO'),
            'playout_loop' => BroadcastSetting::getValue('playout_loop', '1') === '1',
            'emergency_live' => $live['emergency_live'],
            'srt' => [
                'host' => BroadcastSetting::getValue('vps_srt_host', '0.0.0.0'),
                'port' => (int) BroadcastSetting::getValue('vps_srt_port', '10000'),
                'latency_ms' => (int) BroadcastSetting::getValue('vps_srt_latency_ms', '250'),
                'passphrase' => BroadcastSetting::getValue('vps_srt_passphrase', 'NusaTVAmbonSRT2026'),
            ],
            'youtube' => [
                'enabled' => BroadcastSetting::getValue('youtube_push_enabled', '1') === '1',
                'rtmp_url' => BroadcastSetting::getValue('youtube_rtmp_url', 'rtmp://a.rtmp.youtube.com/live2'),
                'stream_key' => BroadcastSetting::getValue('youtube_stream_key', ''),
                'channel_id' => BroadcastSetting::getValue('youtube_channel_id', \App\Models\PlayoutItem::DEFAULT_YOUTUBE_CHANNEL_ID),
            ],
            'facebook' => [
                'enabled' => BroadcastSetting::getValue('facebook_push_enabled', '0') === '1',
                'rtmp_url' => BroadcastSetting::getValue('facebook_rtmp_url', 'rtmps://live-api-s.facebook.com:443/rtmp'),
                'stream_key' => BroadcastSetting::getValue('facebook_stream_key', ''),
            ],
            'site_url' => rtrim((string) url('/'), '/'),
            'current_playout_item' => $live['current_playout_item'] ?? null,
            'next_playout_item' => $live['next_playout_item'] ?? null,
            'active_playlist_id' => $playlist?->id,
            'active_playlist_name' => $playlist?->name,
            'last_heartbeat' => BroadcastSetting::getValue('vps_last_heartbeat'),
        ]);
    }

    public function rundown(Request $request): JsonResponse
    {
        if ($err = $this->authorizePlayout($request)) {
            return $err;
        }

        $playlist = $this->scheduleService->getActivePlayoutPlaylist();
        if (! $playlist) {
            return response()->json(['ok' => true, 'playlist' => null, 'items' => []]);
        }

        return response()->json([
            'ok' => true,
            'playlist' => [
                'id' => $playlist->id,
                'name' => $playlist->name,
                'broadcast_date' => $playlist->broadcast_date?->toDateString(),
                'mode' => $playlist->mode,
                'is_loop' => $playlist->is_loop,
                'status' => $playlist->status,
            ],
            'items' => $playlist->items->map(fn (PlayoutItem $item) => [
                'id' => $item->id,
                'sort_order' => $item->sort_order,
                'title' => $item->title,
                'item_type' => $item->item_type,
                'scheduled_start' => $item->scheduled_start,
                'scheduled_end' => $item->scheduled_end,
                'duration_seconds' => $item->duration_seconds,
                'status' => $item->status,
                'vps_path' => $item->mediaAsset?->vps_path,
                'video_file' => $item->video_file ?: $item->mediaAsset?->file_path,
                'video_url' => ($item->playable_video_url && str_starts_with($item->playable_video_url, '/'))
                    ? rtrim((string) url('/'), '/') . $item->playable_video_url
                    : $item->playable_video_url,
                'video_type' => $item->playable_video_type,
                'has_video' => $item->has_video,
                'resolution' => $item->mediaAsset?->resolution ?? '1920x1080',
                'bitrate_kbps' => $item->mediaAsset?->bitrate_kbps ?? 4000,
            ])->values(),
        ]);
    }

    public function playlistM3u(Request $request): Response|JsonResponse
    {
        if ($err = $this->authorizePlayout($request)) {
            return $err;
        }

        $playlist = $this->scheduleService->getActivePlayoutPlaylist();
        $lines = ['#EXTM3U', '#PLAYLIST:NUSA TV Indonesia - Media Digital Detik Ambon'];

        if ($playlist) {
            foreach ($playlist->items as $item) {
                $path = $item->mediaAsset?->vps_path ?? '/opt/detik-ambon-playout/media/filler.mp4';
                $lines[] = sprintf('#EXTINF:%d,%s (%s WIT)', $item->duration_seconds, $item->title, substr((string) $item->scheduled_start, 0, 5));
                $lines[] = $path;
            }
        }

        return response(implode("\n", $lines) . "\n", 200, [
            'Content-Type' => 'audio/x-mpegurl',
            'Content-Disposition' => 'inline; filename="nusa-tv-rundown.m3u"',
        ]);
    }

    public function heartbeat(Request $request): JsonResponse
    {
        if ($err = $this->authorizePlayout($request)) {
            return $err;
        }

        $now = Carbon::now('Asia/Jayapura');
        BroadcastSetting::setValue('vps_last_heartbeat', $now->toIso8601String(), 'playout');

        if ($request->filled('current_item_id')) {
            $item = PlayoutItem::query()->find($request->integer('current_item_id'));
            if ($item) {
                PlayoutItem::query()
                    ->where('playout_playlist_id', $item->playout_playlist_id)
                    ->where('status', 'playing')
                    ->where('id', '!=', $item->id)
                    ->update(['status' => 'completed', 'actual_ended_at' => $now]);

                $item->update(['status' => 'playing', 'actual_started_at' => $item->actual_started_at ?? $now]);
            }
        }

        if ($request->filled('metrics_summary')) {
            BroadcastLog::query()->create([
                'event_type' => 'vps_heartbeat',
                'program_name' => $request->input('program_name', 'VPS Playout Worker'),
                'mode' => BroadcastSetting::getValue('playout_mode', 'AUTO'),
                'status' => 'ONLINE',
                'operator_name' => 'VPS WORKER UBUNTU',
                'message' => (string) $request->input('metrics_summary'),
                'logged_at' => $now,
            ]);
        }

        return response()->json([
            'ok' => true,
            'recorded_at_wit' => $now->toIso8601String(),
            'playout_status' => BroadcastSetting::getValue('playout_status', 'PLAY'),
            'emergency_live' => BroadcastSetting::getValue('emergency_live', '0') === '1',
        ]);
    }

    public function logEvent(Request $request): JsonResponse
    {
        if ($err = $this->authorizePlayout($request)) {
            return $err;
        }

        $data = $request->validate([
            'event_type' => 'required|string|max:64',
            'program_name' => 'nullable|string|max:255',
            'mode' => 'nullable|string|max:32',
            'status' => 'nullable|string|max:32',
            'operator_name' => 'nullable|string|max:120',
            'message' => 'required|string|max:1000',
        ]);

        $log = BroadcastLog::query()->create([
            'event_type' => $data['event_type'],
            'program_name' => $data['program_name'] ?? null,
            'mode' => $data['mode'] ?? BroadcastSetting::getValue('playout_mode', 'AUTO'),
            'status' => $data['status'] ?? 'OK',
            'operator_name' => $data['operator_name'] ?? 'VPS AUTO PLAYOUT',
            'message' => $data['message'],
            'logged_at' => Carbon::now('Asia/Jayapura'),
        ]);

        return response()->json(['ok' => true, 'log_id' => $log->id], 201);
    }
}
