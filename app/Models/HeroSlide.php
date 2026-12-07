<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class HeroSlide extends Model implements HasMedia
{
    use InteractsWithMedia;

    protected $fillable = [
        'tagline',
        'title_line1',
        'title_line2',
        'text',
        'btn1_label',
        'btn1_url',
        'btn2_label',
        'btn2_url',
        'show_helpline',
        'sort',
        'is_active',
        'key'
    ];

    protected $casts = [
        'show_helpline' => 'boolean',
        'is_active'     => 'boolean',
    ];

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('image')
            ->useDisk('media')
            ->singleFile();

        $this->addMediaCollection('video')
            ->acceptsMimeTypes(['video/mp4', 'video/webm'])
            ->useDisk('media')
            ->singleFile();
    }
    public function registerMediaConversions(?Media $media = null): void
    {
        $this->addMediaConversion('desktop')->width(1920)->quality(80)->format('webp')
            ->performOnCollections('image')->nonQueued();

        $this->addMediaConversion('tablet')->width(1024)->quality(80)->format('webp')
            ->performOnCollections('image')->nonQueued();

        $this->addMediaConversion('mobile')->width(768)->quality(80)->format('webp')
            ->performOnCollections('image')->nonQueued();
    }

    public function bgUrls(): array
    {
        $desktop = $this->getFirstMediaUrl('image', 'desktop') ?: $this->getFirstMediaUrl('image');
        $tablet  = $this->getFirstMediaUrl('image', 'tablet') ?: $desktop;
        $mobile  = $this->getFirstMediaUrl('image', 'mobile') ?: $tablet;

        return compact('desktop', 'tablet', 'mobile');
    }
    public function buttons(): array
    {
        $fix = fn($u) => ! $u
            ? '#'
            : (preg_match('~^(https?:)?//|^/|^#|^mailto:|^tel:~', $u) ? $u : url($u));

        return array_values(array_filter([
            $this->btn1_label ? ['url' => $fix($this->btn1_url), 'style' => 'btn-primary', 'label' => $this->btn1_label] : null,
            $this->btn2_label ? ['url' => $fix($this->btn2_url), 'style' => 'btn-border-white btn-border', 'label' => $this->btn2_label] : null,
        ]));
    }
}
