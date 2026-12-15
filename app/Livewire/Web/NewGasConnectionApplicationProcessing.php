<?php

namespace App\Livewire\Web;

use App\Models\HeroSlide;
use App\Models\MenuItem;
use Livewire\Component;

class NewGasConnectionApplicationProcessing extends Component
{
    public function render()

    {
        $navItems = MenuItem::activeTree();

        $title = 'New Domestic & Commercial Gas Connection Application Processing';

        // Banner image
        $banner = HeroSlide::with('media')
            ->where('is_active', true)->where('key', 'new-gas-connection-application-processing')
            ->first();

        $bg = $banner?->getFirstMediaUrl('image', 'desktop')
            ?: $banner?->getFirstMediaUrl('image')
                ?: asset('assets/images/banner/default.webp');

        return view('livewire.web.new-gas-connection-application-processing', compact('title', 'bg'))
            ->layout('layouts.template-1', compact('navItems', 'title'));
    }
}
