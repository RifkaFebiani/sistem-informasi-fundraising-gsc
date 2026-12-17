<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Article extends Model
{
    use HasFactory;

    protected $fillable = [
        'program_id',
        'title',
        'slug',
        'category',
        'thumbnail',
        'location',
        'excerpt',
        'content',
        'author',
        'is_published',
        'published_at',
        'views_count',
        'wa_notified_at',
        'wa_notified_count',
        'wa_sent_count',
        'wa_notified_period',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'published_at' => 'datetime',
            'views_count' => 'integer',
            'wa_notified_at' => 'datetime',
            'wa_notified_count' => 'integer',
            'wa_sent_count' => 'integer',
        ];
    }

    public function isWaNotified(): bool
    {
        return ! is_null($this->wa_notified_at);
    }

    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->orderBy('published_at', 'desc');
    }

    public function getThumbnailUrlAttribute(): string
    {
        if (!$this->thumbnail) {
            return asset('images/hero_kegiatan_gsc.jpg');
        }

        if (str_starts_with($this->thumbnail, 'http://') || str_starts_with($this->thumbnail, 'https://')) {
            return $this->thumbnail;
        }

        if (str_starts_with($this->thumbnail, 'images/')) {
            return asset($this->thumbnail);
        }

        return asset('storage/' . $this->thumbnail);
    }
}
