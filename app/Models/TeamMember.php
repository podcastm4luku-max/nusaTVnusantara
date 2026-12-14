<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TeamMember extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'role',
        'tv_program_id',
        'department',
        'photo',
        'bio',
        'social_links',
        'is_featured',
        'is_active',
    ];

    protected $casts = [
        'social_links' => 'array',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function tvProgram(): BelongsTo
    {
        return $this->belongsTo(TvProgram::class);
    }

    public function hostedPrograms(): HasMany
    {
        return $this->hasMany(TvProgram::class, 'host_id');
    }

    public function newsArticles(): HasMany
    {
        return $this->hasMany(NewsArticle::class, 'author_id');
    }

    public function getPhotoUrlAttribute(): ?string
    {
        if (! $this->photo) {
            return null;
        }
        if (str_starts_with($this->photo, 'http') || str_starts_with($this->photo, '/')) {
            return $this->photo;
        }
        return asset('storage/' . $this->photo);
    }
}
