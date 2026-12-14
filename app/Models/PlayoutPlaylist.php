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

    public function items(): HasMany
    {
        return $this->hasMany(PlayoutItem::class)->orderBy('sort_order')->orderBy('scheduled_start');
    }
}
