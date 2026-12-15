<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Image\Enums\Fit;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class CapacityInfo extends Model implements HasMedia
{
    use InteractsWithMedia;

    protected $fillable = [
        'file_1',
        'file_2',
        'user_id',
    ];

    public const TABS = [
        'transmission' => ['id' => 4, 'label' => 'Gas Transmission'],
        'sindh'        => ['id' => 3, 'label' => 'Distribution Sindh'],
        'karachi'      => ['id' => 2, 'label' => 'Distribution Karachi'],
        'balochistan'  => ['id' => 1, 'label' => 'Distribution Balochistan'],
    ];

    /** Folder (inside /public) where the PDF files live. Change this to match your project. */
    public const PDF_FOLDER = 'storage/capacity';

    /** The row's PDFs as [title, url, name, updated]. */
    public function documents(): array
    {
        return collect([
            'file_1' => 'Capacity Information',
            'file_2' => 'Segment-wise Capacity Information',
        ])
            ->filter(fn($title, $column) => filled($this->{$column}))
            ->map(fn($title, $column) => [
                'title'   => $title,
                'url'     => asset(self::PDF_FOLDER . '/' . $this->{$column}),
                'name'    => $this->{$column},
                'updated' => $this->updated_at,
            ])
            ->values()
            ->all();
    }
}
