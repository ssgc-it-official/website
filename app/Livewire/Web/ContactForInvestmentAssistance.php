<?php

namespace App\Livewire\Web;

use App\Models\HeroSlide;
use App\Models\MenuItem;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class ContactForInvestmentAssistance extends Component
{

    /**
     * @return Factory|View
     */
    public function render(): Factory|View
    {
        $navItems = MenuItem::activeTree();

        $title = 'Contact for Investment Assistance / Grievances';

        // Banner image
        $banner = HeroSlide::with('media')
            ->where('is_active', true)->where('key', 'contact-for-investment-assistance')
            ->first();

        $bg = $banner?->getFirstMediaUrl('image', 'desktop')
            ?: $banner?->getFirstMediaUrl('image')
                ?: asset('assets/images/banner/default.webp');

        return view('livewire.web.contact-for-investment-assistance', compact('title', 'bg'))
            ->layout('layouts.template-1', compact('navItems', 'title'));
    }
}
