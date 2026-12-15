<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class DocumentSection extends Model implements HasMedia
{
    use InteractsWithMedia;

    protected $fillable = ['name', 'slug', 'heading', 'sub_heading', 'title'];

    // Multiple PDFs per section, stored in the `media` table.
    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('pdf')
            ->acceptsMimeTypes(['application/pdf']);
    }

    // $section->pdf  => first Media model or null
    public function getPdfAttribute()
    {
        return $this->getFirstMedia('pdf');
    }

    // $section->pdfs => all PDFs
    public function getPdfsAttribute()
    {
        return $this->getMedia('pdf');
    }
}
