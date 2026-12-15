<?php

namespace App\Livewire\Web;

use App\Models\HeroSlide;
use App\Models\MenuItem;
use Livewire\Component;

class NoticeOf72ndAgm extends Component
{
    public function render()
    {
        $navItems = MenuItem::activeTree();

        $title = 'Notice of the 72nd Annual General Meeting';

        // Banner image
        $banner = HeroSlide::with('media')
            ->where('is_active', true)->where('key', 'notice-of-72nd-agm')
            ->first();

        $bg = $banner?->getFirstMediaUrl('image', 'desktop')
            ?: $banner?->getFirstMediaUrl('image')
                ?: asset('assets/images/banner/default.webp');

        return view('livewire.web.notice-of-72nd-agm', compact('title'))
            ->layout('layouts.template-1', compact('navItems', 'title'));
    }
}
