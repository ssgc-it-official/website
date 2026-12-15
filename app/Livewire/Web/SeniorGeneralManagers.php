<?php

namespace App\Livewire\Web;

use App\Models\HeroSlide;
use App\Models\MenuItem;
use App\Models\Sgm;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class SeniorGeneralManagers extends Component
{
    /**
     * @return Factory|View
     */
    public function render(): Factory|View
    {
        $navItems = MenuItem::activeTree();

        $title = 'Senior General Managers';

        $sgms = Sgm::all();

        // Banner image
        $banner = HeroSlide::with('media')
            ->where('is_active', true)->where('key', 'sgms')
            ->first();

        $bg = $banner?->getFirstMediaUrl('image', 'desktop')
            ?: $banner?->getFirstMediaUrl('image')
                ?: asset('assets/images/banner/default.webp');


        return view('livewire.web.senior-general-managers', compact('title', 'sgms', 'bg', 'title'))
            ->layout('layouts.template-1', compact('navItems', 'title'));
    }
}
