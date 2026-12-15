<?php

namespace App\Livewire\Web;

use App\Models\HeroSlide;
use App\Models\BlacklistedFirm;
use App\Models\MenuItem;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class BlacklistedFirms extends Component
{
    /**
     * @return Factory|View
     */
    public function render(): Factory|View
    {
        $navItems = MenuItem::activeTree();

        $title = 'Blacklisted Firms';

        $firms = BlacklistedFirm::orderBy('created_at', 'DESC')->get();

        // Banner image
        $banner = HeroSlide::with('media')
            ->where('is_active', true)->where('key', 'blacklisted-firms')
            ->first();

        $bg = $banner?->getFirstMediaUrl('image', 'desktop')
            ?: $banner?->getFirstMediaUrl('image')
                ?: asset('assets/images/banner/default.webp');

        return view('livewire.web.blacklisted-firms', compact('title', 'firms', 'bg'))
            ->layout('layouts.template-1', compact('navItems', 'title'));
    }
}
