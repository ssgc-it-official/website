<?php

namespace App\Livewire\Web;

use App\Models\HeroSlide;
use App\Models\MenuItem;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class ScrutinizerReportForAgm2022 extends Component
{
    /**
     * @return Factory|View
     */
    public function render(): Factory|View
    {
        $navItems = MenuItem::activeTree();

        $title = 'Scrutinizer Report for AGM 2022 held on 29 December 2023';

        // Banner image
        $banner = HeroSlide::with('media')
            ->where('is_active', true)->where('key', 'scrutinizer-report-for-agm-2022')
            ->first();

        $bg = $banner?->getFirstMediaUrl('image', 'desktop')
            ?: $banner?->getFirstMediaUrl('image')
                ?: asset('assets/images/banner/default.webp');

        return view('livewire.web.scrutinizer-report-for-agm-2022', compact('title', 'bg'))
            ->layout('layouts.template-1', compact('navItems', 'title'));
    }
}
