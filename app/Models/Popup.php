<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Spatie\Image\Enums\Fit;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class Popup extends Model implements HasMedia
{
    use InteractsWithMedia;

    protected $fillable = [
        'title',
        'slug',
        'start_date',
        'end_date',
        'is_active',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'is_active' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::creating(function (Popup $popup) {
            if (empty($popup->slug)) {
                $popup->slug = Str::slug($popup->title);
            }
        });
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('popup_image')
            ->singleFile()
            ->acceptsMimeTypes(['image/jpeg', 'image/webp']);
    }

    public function registerMediaConversions(?Media $media = null): void
    {
        $this->addMediaConversion('square_600')
            ->fit(Fit::Crop, 600, 600)
            ->nonQueued(); // Crops immediately on upload so it's ready right away
    }

    /**
     * Scope to fetch an active popup scheduled for today by slug or ID.
     */
    public function scopeActiveForTarget(Builder $query, string|int $identifier): Builder
    {
        $today = now()->toDateString();

        return $query->where('is_active', true)
            ->whereDate('start_date', '<=', $today)
            ->whereDate('end_date', '>=', $today)
            ->where(function (Builder $q) use ($identifier) {
                $q->where('slug', $identifier);
                if (is_numeric($identifier)) {
                    $q->orWhere('id', $identifier);
                }
            });
    }
}