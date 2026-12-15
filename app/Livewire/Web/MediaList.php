<?php

namespace App\Livewire\Web;

use App\Models\HeroSlide;
use App\Models\MediaCategory;
use App\Models\MediaPost;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.template-1')]
class MediaList extends Component
{
    use WithPagination;

    public MediaCategory $category;

    public ?HeroSlide $banner = null;

    public string $bg = '';

    public function mount(string $categorySlug): void
    {
        $this->category = MediaCategory::where('slug', $categorySlug)
            ->where('status', 'active')
            ->firstOrFail();

        $this->banner = HeroSlide::with('media')
            ->where('is_active', true)
            ->where('key', $this->category->slug)
            ->first();

        $this->bg = $this->banner?->getFirstMediaUrl('image', 'desktop')
            ?: $this->banner?->getFirstMediaUrl('image')
            ?: asset('assets/images/banner/default.webp');
    }

    public function render()
    {
        if ($this->category->slug === 'advertisements') {
            return view('livewire.web.media-list', [
                'posts'  => null,
                'images' => $this->category->galleryImagesQuery()->paginate(12),
            ]);
        }

        $posts = MediaPost::with('media')
            ->where('category_id', $this->category->id)
            ->where('is_active', true)
            ->orderByDesc('published_at')
            ->paginate(9);

        return view('livewire.web.media-list', [
            'posts'  => $posts,
            'images' => null,
        ]);
    }
}
