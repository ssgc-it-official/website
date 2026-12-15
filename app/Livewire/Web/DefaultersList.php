<?php

namespace App\Livewire\Web;

use App\Models\HeroSlide;
use App\Models\MenuItem;
use Livewire\Component;

class DefaultersList extends Component
{
    public function render()
    {
        // Banner image
        $banner = HeroSlide::with('media')
            ->where('is_active', true)->where('key', 'defaulters-list')
            ->first();

        $bg = $banner?->getFirstMediaUrl('image', 'desktop')
            ?: $banner?->getFirstMediaUrl('image')
                ?: asset('assets/images/banner/default.webp');

        $navItems = MenuItem::activeTree();

        $title = 'Defaulters\' List';

        return view('livewire.web.defaulters-list', compact('bg','title'))
            ->layout('layouts.template-1', compact('navItems', 'title'));
    }
}
