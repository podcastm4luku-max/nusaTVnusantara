<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PlayoutPlaylist extends Model
{
    protected $fillable = [
        'name',
        'broadcast_date',
        'mode',
        'is_loop',
        'is_active',
        'status',
        'notes',
    ];

    protected $casts = [
        'broadcast_date' => 'date',
        'is_loop' => 'boolean',
        'is_active' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::saved(function (self $playlist): void {
            if (! $playlist->is_active) {
                return;
            }

            self::query()
                ->where('id', '!=', $playlist->id)
                ->where('is_active', true)
                ->update(['is_active' => false]);

            BroadcastSetting::setValue('playout_mode', strtoupper((string) ($playlist->mode ?: 'auto')), 'playout');
            BroadcastSetting::setValue('playout_loop', $playlist->is_loop ? '1' : '0', 'playout');

            if ($playlist->status === 'paused') {
                BroadcastSetting::setValue('playout_status', 'PAUSED', 'playout');
            } elseif (in_array($playlist->status, ['playing', 'scheduled'], true)) {
                BroadcastSetting::setValue('playout_status', 'PLAY', 'playout');
            }
        });
    }

    public function items(): HasMany
    {
        return $this->hasMany(PlayoutItem::class)->orderBy('sort_order')->orderBy('scheduled_start');
    }
}
