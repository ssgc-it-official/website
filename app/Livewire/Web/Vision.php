<?php

namespace App\Livewire\Web;

use App\Models\HeroSlide;
use App\Models\MenuItem;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class Vision extends Component
{
    public function render(): Factory|View
    {
        $navItems = MenuItem::activeTree();

        // Banner image
        $banner = HeroSlide::with('media')
            ->where('is_active', true)->where('key', 'vision-mission')
            ->first();

        $bg = $banner?->getFirstMediaUrl('image', 'desktop')
        ?: $banner?->getFirstMediaUrl('image')
        ?: asset('assets/images/banner/default.webp');

        $title = 'Vison & Mission';

        return view('livewire.web.vision', compact('bg', 'title'))
            ->layout('layouts.template-1', compact('navItems', 'title'));
    }
}
