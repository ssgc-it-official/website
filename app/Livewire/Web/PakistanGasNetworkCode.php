<?php

namespace App\Livewire\Web;

use App\Models\HeroSlide;
use App\Models\MenuItem;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class PakistanGasNetworkCode extends Component
{
    /**
     * @return Factory|View
     */
    public function render(): Factory|View
    {
        $navItems = MenuItem::activeTree();

        $title = 'Pakistan Gas Network Code';

       // Banner image
        $banner = HeroSlide::with('media')
            ->where('is_active', true)->where('key', 'pakistan-gas-network-code')
            ->first();

        $bg = $banner?->getFirstMediaUrl('image', 'desktop')
            ?: $banner?->getFirstMediaUrl('image')
                ?: asset('assets/images/banner/default.webp');

        return view('livewire.web.pakistan-gas-network-code', compact('title', 'bg'))
            ->layout('layouts.template-1', compact('navItems', 'title'));
    }
}
