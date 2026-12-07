<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class MediaCategory extends Model
{
    protected $fillable = ['name', 'slug', 'status', 'gallery_only'];

    protected $casts = ['gallery_only' => 'boolean'];

    public function galleryImagesQuery(): Builder
    {
        return Media::query()
            ->where('model_type', MediaPost::class)
            ->where('collection_name', 'gallery')
            ->whereIn('model_id', function ($q) {
                $q->select('id')
                    ->from((new MediaPost)->getTable())
                    ->where('category_id', $this->id)
                    ->where('is_active', true);
            })
            ->orderByDesc('created_at')
            ->orderByDesc('id');
    }
}
