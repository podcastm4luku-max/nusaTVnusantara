<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PlayoutItem extends Model
{
    protected $fillable = [
        'playout_playlist_id',
        'media_asset_id',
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
}
