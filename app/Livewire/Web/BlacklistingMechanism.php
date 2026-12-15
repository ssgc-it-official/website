<?php

namespace App\Livewire\Web;

use App\Models\HeroSlide;
use App\Models\MenuItem;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class BlacklistingMechanism extends Component
{
    /**
     * @return Factory|View
     */
    public function render(): Factory|View
    {
        $navItems = MenuItem::activeTree();

        $title = 'Blacklisting Mechanism';

        // Banner image
        $banner = HeroSlide::with('media')
            ->where('is_active', true)->where('key', 'blacklisting-mechanism')
            ->first();

        $bg = $banner?->getFirstMediaUrl('image', 'desktop')
            ?: $banner?->getFirstMediaUrl('image')
                ?: asset('assets/images/banner/default.webp');

        return view('livewire.web.blacklisting-mechanism', compact('title', 'bg'))
            ->layout('layouts.template-1', compact('navItems', 'title'));
    }
}
