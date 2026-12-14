<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NewsArticle extends Model
{
    protected $fillable = [
        'category_id',
        'tv_program_id',
        'author_id',
        'title',
        'slug',
        'excerpt',
        'content',
        'featured_image',
        'image_caption',
        'video_file',
        'video_caption',
        'is_headline',
        'is_breaking',
        'status',
        'views',
        'published_at',
    ];

    protected $casts = [
        'is_headline' => 'boolean',
        'is_breaking' => 'boolean',
        'published_at' => 'datetime',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function tvProgram(): BelongsTo
    {
        return $this->belongsTo(TvProgram::class);
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(TeamMember::class, 'author_id');
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    public function getImageUrlAttribute(): string
    {
        if (! $this->featured_image) {
            return asset('images/tv/program-detik-news.jpg');
        }
        if (str_starts_with($this->featured_image, 'http') || str_starts_with($this->featured_image, '/')) {
            return $this->featured_image;
        }
        return asset('storage/' . $this->featured_image);
    }

    public function getVideoUrlAttribute(): ?string
    {
        if (! $this->video_file) {
            return null;
        }
        if (str_starts_with($this->video_file, 'http') || str_starts_with($this->video_file, '/')) {
            return $this->video_file;
        }
        return asset('storage/' . $this->video_file);
    }

    public function getHasVideoAttribute(): bool
    {
        return filled($this->video_file);
    }
}
