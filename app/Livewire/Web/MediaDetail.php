<?php

namespace App\Livewire\Web;

use App\Models\MediaPost;
use Livewire\Attributes\Layout;
use Livewire\Component;
use App\Models\HeroSlide;
use App\Models\MediaCategory;

#[Layout('layouts.template-1')]
class MediaDetail extends Component
{
    public MediaPost $post;
    public MediaCategory $category;

    public ?HeroSlide $banner = null;

    public string $bg = '';
    public function mount(string $categorySlug, string $postSlug): void
    {
        $this->category = MediaCategory::where('slug', $categorySlug)
            ->where('status', 'active')
            ->firstOrFail();
        $this->post = MediaPost::with(['media', 'category'])
            ->where('slug', $postSlug)
            ->where('is_active', true)
            ->whereHas('category', fn($q) => $q->where('slug', $categorySlug))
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
        return view('livewire.web.media-detail');
    }
}
