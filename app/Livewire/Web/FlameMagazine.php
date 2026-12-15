<?php

namespace App\Livewire\Web;

use App\Models\FlameMagazine as Magazine;
use App\Models\HeroSlide;
use App\Models\MenuItem;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.template-1')]
class FlameMagazine extends Component
{
    public function render(): View
    {
        $issues = Magazine::with('media')
            ->where('is_active', true)
            ->orderByDesc('published_at')
            ->get();

        $navItems = MenuItem::activeTree();

        $title = 'Financial Reports';

        // Banner image
        $banner = HeroSlide::with('media')
            ->where('is_active', true)->where('key', 'flame-magazine')
            ->first();

        $bg = $banner?->getFirstMediaUrl('image', 'desktop')
            ?: $banner?->getFirstMediaUrl('image')
                ?: asset('assets/images/banner/default.webp');

        return view('livewire.web.flame-magazine', compact('issues', 'bg'))
            ->layout('layouts.template-1', compact('navItems', 'title'));
    }
}
