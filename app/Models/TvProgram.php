<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TvProgram extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'tagline',
        'description',
        'thumbnail',
        'schedule_label',
        'category',
        'host_id',
        'is_featured',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function host(): BelongsTo
    {
        return $this->belongsTo(TeamMember::class, 'host_id');
    }

    public function teamMembers(): HasMany
    {
        return $this->hasMany(TeamMember::class, 'tv_program_id');
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(BroadcastSchedule::class);
    }

    public function newsArticles(): HasMany
    {
        return $this->hasMany(NewsArticle::class);
    }

    public function videos(): HasMany
    {
        return $this->hasMany(Video::class);
    }

    public function mediaAssets(): HasMany
    {
        return $this->hasMany(MediaAsset::class);
    }

    public function getThumbnailUrlAttribute(): string
    {
        if (! $this->thumbnail) {
            return asset('images/tv/studio-hero.jpg');
        }
        if (str_starts_with($this->thumbnail, 'http') || str_starts_with($this->thumbnail, '/')) {
            return $this->thumbnail;
        }
        return asset('storage/' . $this->thumbnail);
    }
}
