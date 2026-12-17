<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Program extends Model
{
    use HasFactory;

    public const CATEGORY_ZAKAT = 'Zakat';
    public const CATEGORY_WAKAF = 'Wakaf';

    protected $fillable = [
        'title',
        'slug',
        'category',
        'short_description',
        'description',
        'target_amount',
        'collected_amount',
        'is_general',
        'is_active',
        'banner_image',
        'start_date',
        'end_date',
    ];

    protected function casts(): array
    {
        return [
            'target_amount' => 'integer',
            'collected_amount' => 'integer',
            'is_general' => 'boolean',
            'is_active' => 'boolean',
            'start_date' => 'date',
            'end_date' => 'date',
        ];
    }

    public function donations()
    {
        return $this->hasMany(Donation::class);
    }

    public function verifiedDonations()
    {
        return $this->hasMany(Donation::class)->where('status', 'verified');
    }

    public function articles()
    {
        return $this->hasMany(Article::class);
    }

    public function publishedArticles()
    {
        return $this->hasMany(Article::class)
            ->where('is_published', true)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->orderBy('published_at', 'desc');
    }

    public function isZakat(): bool
    {
        return strcasecmp((string) $this->category, self::CATEGORY_ZAKAT) === 0;
    }

    public function isWakaf(): bool
    {
        return strcasecmp((string) $this->category, self::CATEGORY_WAKAF) === 0;
    }

    public function scopeZakat($query)
    {
        return $query->where('category', self::CATEGORY_ZAKAT);
    }

    public function scopeWakaf($query)
    {
        return $query->where('category', self::CATEGORY_WAKAF);
    }

    public function scopeNonZakat($query)
    {
        return $query->where(function ($q) {
            $q->whereNull('category')
              ->orWhere('category', '!=', self::CATEGORY_ZAKAT);
        });
    }

    public function recalculateCollectedAmount(): void
    {
        $this->collected_amount = $this->verifiedDonations()->sum('amount');
        $this->save();
    }

    public function getProgressPercentageAttribute(): float
    {
        if (!$this->target_amount || $this->target_amount <= 0) {
            return 0.0;
        }

        return min(100.0, round(($this->collected_amount / $this->target_amount) * 100, 1));
    }

    public function getBannerUrlAttribute(): string
    {
        if (!$this->banner_image) {
            return asset('images/hero_kegiatan_gsc.jpg');
        }

        if (str_starts_with($this->banner_image, 'http://') || str_starts_with($this->banner_image, 'https://')) {
            return $this->banner_image;
        }

        if (str_starts_with($this->banner_image, 'images/')) {
            return asset($this->banner_image);
        }

        return asset('storage/' . $this->banner_image);
    }
}
