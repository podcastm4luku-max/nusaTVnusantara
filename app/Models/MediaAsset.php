<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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

    public function tvProgram(): BelongsTo
    {
        return $this->belongsTo(TvProgram::class);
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
