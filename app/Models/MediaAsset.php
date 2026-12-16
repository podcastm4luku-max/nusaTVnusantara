<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class MediaAsset extends Model
{
    protected $fillable = [
        'title',
        'asset_type',
        'file_path',
        'vps_path',
        'duration_seconds',
        'resolution',
        'bitrate_kbps',
        'tv_program_id',
        'status',
        'notes',
    ];

    protected static function booted(): void
    {
        static::saving(function (self $asset): void {
            if (blank($asset->vps_path)) {
                $slug = Str::slug((string) $asset->title) ?: 'materi-siaran';
                $asset->vps_path = '/opt/detik-ambon-playout/media/' . $slug . '.mp4';
            }
        });
    }

    public function tvProgram(): BelongsTo
    {
        return $this->belongsTo(TvProgram::class);
    }

    public function getVideoUrlAttribute(): ?string
    {
        if (blank($this->file_path)) {
            return null;
        }

        if (str_starts_with($this->file_path, 'http') || str_starts_with($this->file_path, '/')) {
            return $this->file_path;
        }

        return '/storage/' . ltrim($this->file_path, '/');
    }

    public function getHasPlayableVideoAttribute(): bool
    {
        return filled($this->file_path);
    }

    public function getDurationFormattedAttribute(): string
    {
        $secs = (int) $this->duration_seconds;
        $h = intdiv($secs, 3600);
        $m = intdiv($secs % 3600, 60);
        $s = $secs % 60;
        return sprintf('%02d:%02d:%02d', $h, $m, $s);
    }
}
