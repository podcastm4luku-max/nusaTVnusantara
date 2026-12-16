<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;

class PlayoutItem extends Model
{
    protected static bool $videoColumnsChecked = false;

    protected $fillable = [
        'playout_playlist_id',
        'media_asset_id',
        'video_file',
        'video_url',
        'tv_program_id',
        'title',
        'item_type',
        'scheduled_start',
        'scheduled_end',
        'duration_seconds',
        'sort_order',
        'status',
        'actual_started_at',
        'actual_ended_at',
    ];

    protected $casts = [
        'actual_started_at' => 'datetime',
        'actual_ended_at' => 'datetime',
    ];

    public static function ensureVideoColumnsExist(): void
    {
        if (self::$videoColumnsChecked) {
            return;
        }
        self::$videoColumnsChecked = true;

        try {
            if (! Schema::hasTable('playout_items')) {
                return;
            }
            $needsFile = ! Schema::hasColumn('playout_items', 'video_file');
            $needsUrl = ! Schema::hasColumn('playout_items', 'video_url');
            if ($needsFile || $needsUrl) {
                Schema::table('playout_items', function (Blueprint $table) use ($needsFile, $needsUrl): void {
                    if ($needsFile) {
                        $table->string('video_file')->nullable()->after('media_asset_id');
                    }
                    if ($needsUrl) {
                        $table->string('video_url')->nullable()->after($needsFile ? 'video_file' : 'media_asset_id');
                    }
                });
            }
        } catch (\Throwable) {
            // Non-blocking fallback for environments without DDL privileges
        }
    }

    protected static function booted(): void
    {
        static::saving(function (self $item): void {
            self::ensureVideoColumnsExist();
            if (filled($item->scheduled_start)) {
                $item->scheduled_start = self::normalizeTimeString((string) $item->scheduled_start);
            }

            if (filled($item->scheduled_end)) {
                $item->scheduled_end = self::normalizeTimeString((string) $item->scheduled_end);
            }

            if (filled($item->scheduled_start) && filled($item->scheduled_end)) {
                $startSec = self::timeToSeconds((string) $item->scheduled_start);
                $endSec = self::timeToSeconds((string) $item->scheduled_end);
                $diff = $endSec > $startSec ? ($endSec - $startSec) : (($endSec + 86400) - $startSec);
                if ($diff > 0) {
                    $item->duration_seconds = $diff;
                }
            } elseif (empty($item->duration_seconds) || (int) $item->duration_seconds <= 0) {
                $assetDuration = $item->media_asset_id
                    ? MediaAsset::query()->whereKey($item->media_asset_id)->value('duration_seconds')
                    : null;
                $item->duration_seconds = (int) ($assetDuration ?: 3600);
            }

            if (empty($item->tv_program_id) && $item->media_asset_id) {
                $item->tv_program_id = MediaAsset::query()->whereKey($item->media_asset_id)->value('tv_program_id');
            }
        });
    }

    public static function normalizeTimeString(string $time): string
    {
        $time = trim($time);
        if (preg_match('/^(\d{1,2}):(\d{2})(?::(\d{2}))?$/', $time, $m)) {
            return sprintf('%02d:%02d:%02d', (int) $m[1], (int) $m[2], isset($m[3]) ? (int) $m[3] : 0);
        }

        return $time;
    }

    public static function timeToSeconds(string $time): int
    {
        $parts = explode(':', self::normalizeTimeString($time));
        $h = (int) ($parts[0] ?? 0);
        $m = (int) ($parts[1] ?? 0);
        $s = (int) ($parts[2] ?? 0);

        return (($h % 24) * 3600) + (($m % 60) * 60) + ($s % 60);
    }

    public function playlist(): BelongsTo
    {
        return $this->belongsTo(PlayoutPlaylist::class, 'playout_playlist_id');
    }

    public function mediaAsset(): BelongsTo
    {
        return $this->belongsTo(MediaAsset::class);
    }

    public function tvProgram(): BelongsTo
    {
        return $this->belongsTo(TvProgram::class);
    }

    public const DEFAULT_YOUTUBE_CHANNEL_ID = 'UCuHB7l28Yzel2BP_2NI5Pzw';

    public static function isYouTubeStreamKey(string $value): bool
    {
        return (bool) preg_match('/^[a-z0-9]{4}(?:-[a-z0-9]{4}){3,4}$/i', trim($value));
    }

    public static function resolveYouTubeChannelId(?string $input = null, bool $allowNetwork = true): string
    {
        $raw = trim((string) $input);

        if (preg_match('/(UC[A-Za-z0-9_-]{22})/', $raw, $m)) {
            return $m[1];
        }

        $handle = null;
        if (preg_match('/@([A-Za-z0-9._-]+)/', $raw, $m)) {
            $handle = '@' . $m[1];
        }

        if ($handle !== null && $allowNetwork) {
            $cached = Cache::remember('yt_channel_id_' . md5(strtolower($handle)), 86400, function () use ($handle): ?string {
                try {
                    $resp = Http::timeout(5)
                        ->withHeaders(['User-Agent' => 'Mozilla/5.0'])
                        ->get('https://www.youtube.com/' . $handle);

                    if ($resp->ok()) {
                        $body = $resp->body();
                        if (preg_match('/"(?:externalId|channelId)":"(UC[A-Za-z0-9_-]{22})"/', $body, $cm)) {
                            return $cm[1];
                        }
                        if (preg_match('/channel\/(UC[A-Za-z0-9_-]{22})/', $body, $cm)) {
                            return $cm[1];
                        }
                    }
                } catch (\Throwable) {
                    // Fallback below
                }

                return null;
            });

            if (is_string($cached) && preg_match('/^UC[A-Za-z0-9_-]{22}$/', $cached)) {
                return $cached;
            }
        }

        $saved = trim((string) BroadcastSetting::getValue('youtube_channel_id', ''));
        if (preg_match('/^UC[A-Za-z0-9_-]{22}$/', $saved)) {
            return $saved;
        }

        return self::DEFAULT_YOUTUBE_CHANNEL_ID;
    }

    public static function buildLiveEmbedUrl(?string $liveUrl): string
    {
        $raw = trim((string) $liveUrl);
        if ($raw === '' || ! str_contains(strtolower($raw), 'youtube.com')) {
            return $raw;
        }

        if (str_contains(strtolower($raw), 'youtube.com/embed/')) {
            return $raw;
        }

        if (preg_match('/(?:youtube\.com\/(?:watch\?.*?v=|live\/|shorts\/)|youtu\.be\/)([A-Za-z0-9_-]{11})/', $raw, $m)) {
            return 'https://www.youtube.com/embed/' . $m[1] . '?autoplay=1&mute=1&rel=0&modestbranding=1&enablejsapi=1';
        }

        $channelId = self::resolveYouTubeChannelId($raw, false);

        return 'https://www.youtube.com/embed/live_stream?channel=' . $channelId . '&autoplay=1&mute=1&rel=0&modestbranding=1&enablejsapi=1';
    }

    /**
     * Normalize any YouTube link, video ID, @handle, stream key, or direct media URL
     * into a ready-to-play URL for the web player & Control Room.
     */
    public static function normalizeExternalMediaInput(string $input): array
    {
        $raw = trim($input);

        // 1. YouTube Live Stream Key (e.g. rbvv-cqxr-v02v-sc5f-azwr)
        if (self::isYouTubeStreamKey($raw)) {
            $stationLiveUrl = (string) BroadcastSetting::getValue('live_stream_url', 'https://www.youtube.com/@detikambon-q8l/streams');
            $channelId = self::resolveYouTubeChannelId($stationLiveUrl);
            BroadcastSetting::setValue('youtube_stream_key', $raw, 'streaming');
            BroadcastSetting::setValue('youtube_rtmp_url', 'rtmp://a.rtmp.youtube.com/live2', 'streaming');
            BroadcastSetting::setValue('youtube_channel_id', $channelId, 'streaming');

            return [
                'url' => 'https://www.youtube.com/embed/live_stream?channel=' . $channelId . '&autoplay=1&mute=1&rel=0&modestbranding=1&enablejsapi=1',
                'is_stream_key' => true,
                'stream_key' => $raw,
                'channel_id' => $channelId,
                'kind' => 'youtube_stream_key',
            ];
        }

        // 2. Bare 11-character YouTube Video ID (e.g. dQw4w9WgXcQ)
        if (preg_match('/^[A-Za-z0-9_-]{11}$/', $raw)) {
            return [
                'url' => 'https://www.youtube.com/watch?v=' . $raw,
                'is_stream_key' => false,
                'stream_key' => null,
                'channel_id' => null,
                'kind' => 'youtube_video',
            ];
        }

        // 3. YouTube live_stream embed URL already provided
        if (str_contains(strtolower($raw), 'youtube.com/embed/live_stream')) {
            $url = str_starts_with($raw, 'http') ? $raw : ('https://' . ltrim($raw, '/'));

            return [
                'url' => $url,
                'is_stream_key' => false,
                'stream_key' => null,
                'channel_id' => self::resolveYouTubeChannelId($url),
                'kind' => 'youtube_live',
            ];
        }

        // 4. Standard YouTube video / live / shorts / embed / studio / youtu.be URL (with or without https://)
        if (preg_match('/(?:(?:studio\.)?youtube\.com\/(?:watch\?.*?v=|embed\/|shorts\/|live\/|video\/)|youtu\.be\/)([A-Za-z0-9_-]{11})/', $raw, $m)) {
            return [
                'url' => 'https://www.youtube.com/watch?v=' . $m[1],
                'is_stream_key' => false,
                'stream_key' => null,
                'channel_id' => null,
                'kind' => 'youtube_video',
            ];
        }

        // 5. YouTube Channel URL, Channel ID (UC...), or @handle
        if (
            preg_match('/^UC[A-Za-z0-9_-]{22}$/', $raw)
            || str_starts_with($raw, '@')
            || (str_contains(strtolower($raw), 'youtube.com/') && (str_contains($raw, '/@') || str_contains($raw, '/channel/')))
        ) {
            $channelId = self::resolveYouTubeChannelId($raw);
            BroadcastSetting::setValue('youtube_channel_id', $channelId, 'streaming');

            return [
                'url' => 'https://www.youtube.com/embed/live_stream?channel=' . $channelId . '&autoplay=1&mute=1&rel=0&modestbranding=1&enablejsapi=1',
                'is_stream_key' => false,
                'stream_key' => null,
                'channel_id' => $channelId,
                'kind' => 'youtube_live',
            ];
        }

        // 6. Regular external URL (auto-prepend https:// if user omitted scheme)
        if (! str_starts_with($raw, 'http://') && ! str_starts_with($raw, 'https://') && ! str_starts_with($raw, '/')) {
            $raw = 'https://' . ltrim($raw, '/');
        }

        return [
            'url' => $raw,
            'is_stream_key' => false,
            'stream_key' => null,
            'channel_id' => null,
            'kind' => 'direct',
        ];
    }

    public function getPlayableVideoUrlAttribute(): ?string
    {
        if (filled($this->video_file)) {
            $file = trim((string) $this->video_file);
            if (str_starts_with($file, 'http') || str_starts_with($file, '/')) {
                return $file;
            }

            return '/storage/' . ltrim($file, '/');
        }

        if (filled($this->video_url)) {
            $url = trim((string) $this->video_url);

            if (self::isYouTubeStreamKey($url)) {
                $channelId = self::resolveYouTubeChannelId((string) BroadcastSetting::getValue('live_stream_url', ''));

                return 'https://www.youtube.com/embed/live_stream?channel=' . $channelId . '&autoplay=1&mute=1&rel=0&modestbranding=1&enablejsapi=1';
            }

            if (str_contains(strtolower($url), 'youtube.com/embed/live_stream')) {
                return $url;
            }

            if (preg_match('/(?:(?:studio\.)?youtube\.com\/(?:watch\?.*?v=|embed\/|shorts\/|live\/|video\/)|youtu\.be\/)([A-Za-z0-9_-]{11})/', $url, $m)) {
                return 'https://www.youtube.com/embed/' . $m[1] . '?autoplay=1&mute=1&rel=0&modestbranding=1&enablejsapi=1';
            }

            if (preg_match('/^[A-Za-z0-9_-]{11}$/', $url)) {
                return 'https://www.youtube.com/embed/' . $url . '?autoplay=1&mute=1&rel=0&modestbranding=1&enablejsapi=1';
            }

            if (
                preg_match('/^UC[A-Za-z0-9_-]{22}$/', $url)
                || str_starts_with($url, '@')
                || (str_contains(strtolower($url), 'youtube.com/') && (str_contains($url, '/@') || str_contains($url, '/channel/')))
            ) {
                $channelId = self::resolveYouTubeChannelId($url);

                return 'https://www.youtube.com/embed/live_stream?channel=' . $channelId . '&autoplay=1&mute=1&rel=0&modestbranding=1&enablejsapi=1';
            }

            return $url;
        }

        if ($this->mediaAsset && filled($this->mediaAsset->file_path)) {
            return $this->mediaAsset->video_url;
        }

        return null;
    }

    public function getPlayableVideoTypeAttribute(): ?string
    {
        $url = $this->playable_video_url;
        if (! $url) {
            return null;
        }

        $path = strtolower((string) parse_url($url, PHP_URL_PATH));
        if (preg_match('/\.(mp3|wav|m4a|aac|ogg)$/', $path)) {
            return 'audio';
        }

        if (filled($this->video_file) || ($this->mediaAsset && filled($this->mediaAsset->file_path) && blank($this->video_url))) {
            return 'mp4';
        }

        $lower = strtolower($url);
        if (str_contains($lower, '.m3u8')) {
            return 'hls';
        }
        if (str_contains($lower, 'youtube.com/embed/') || str_contains($lower, 'youtu.be')) {
            return 'youtube';
        }

        if (preg_match('/\.(mp4|webm|mov|m4v|ogv|mkv)$/', $path)) {
            return 'mp4';
        }

        return 'iframe';
    }

    public function getHasVideoAttribute(): bool
    {
        return filled($this->playable_video_url);
    }

    public function getVideoLabelAttribute(): string
    {
        if (filled($this->video_file)) {
            return basename((string) $this->video_file);
        }

        if (filled($this->video_url)) {
            if ($this->playable_video_type === 'youtube') {
                return 'YouTube Video';
            }

            $base = basename((string) parse_url((string) $this->video_url, PHP_URL_PATH));

            return $base !== '' ? $base : 'URL Video';
        }

        if ($this->mediaAsset && filled($this->mediaAsset->file_path)) {
            return basename((string) $this->mediaAsset->file_path);
        }

        if ($this->mediaAsset && filled($this->mediaAsset->vps_path)) {
            return basename((string) $this->mediaAsset->vps_path) . ' (VPS)';
        }

        return 'Belum ada video';
    }

    public function getYoutubeVideoIdAttribute(): ?string
    {
        $url = (string) ($this->playable_video_url ?: $this->video_url ?: '');
        if ($url !== '' && preg_match('/(?:embed\/|watch\?.*?v=|live\/|shorts\/|youtu\.be\/)([A-Za-z0-9_-]{11})/', $url, $m)) {
            return $m[1];
        }

        return null;
    }

    public function getThumbnailUrlAttribute(): string
    {
        if ($ytId = $this->youtube_video_id) {
            return 'https://img.youtube.com/vi/' . $ytId . '/mqdefault.jpg';
        }

        if ($this->tvProgram && filled($this->tvProgram->thumbnail_url)) {
            return $this->tvProgram->thumbnail_url;
        }

        return match ($this->item_type) {
            'breaking' => '/images/tv/program-detik-news.jpg',
            'live' => '/images/tv/studio-hero.jpg',
            default => '/images/tv/studio-hero.jpg',
        };
    }
}
