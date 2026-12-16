<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Schema\Blueprint;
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
            if (preg_match('/(?:youtube\.com\/(?:watch\?v=|embed\/|shorts\/|live\/)|youtu\.be\/)([A-Za-z0-9_-]{11})/', $url, $m)) {
                return 'https://www.youtube.com/embed/' . $m[1] . '?autoplay=1&mute=1&rel=0&modestbranding=1&enablejsapi=1';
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
}
