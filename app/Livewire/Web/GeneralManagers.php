<?php

namespace App\Livewire\Web;

use App\Models\HeroSlide;
use App\Models\MenuItem;
use App\Models\Gm;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class GeneralManagers extends Component
{
    /**
     * @return Factory|View
     */
    public function render(): Factory|View
    {
        $navItems = MenuItem::activeTree();

        $title = 'General Managers';

        $gms = Gm::all();

        // Banner image
        $banner = HeroSlide::with('media')
            ->where('is_active', true)->where('key', 'gms')
            ->first();

        $bg = $banner?->getFirstMediaUrl('image', 'desktop')
            ?: $banner?->getFirstMediaUrl('image')
                ?: asset('assets/images/banner/default.webp');


        return view('livewire.web.general-managers', compact('title', 'gms', 'bg'))
            ->layout('layouts.template-1', compact('navItems', 'title'));
    }
}
