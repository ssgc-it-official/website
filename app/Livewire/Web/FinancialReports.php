<?php

namespace App\Livewire\Web;

use App\Models\FinancialReport;
use App\Models\HeroSlide;
use App\Models\MenuItem;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class FinancialReports extends Component
{

    /**
     * @return Factory|View
     */
    public function render(): Factory|View
    {
        $reportsByYear = FinancialReport::query()
            ->orderByDesc('year')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->groupBy('year')
            ->map(fn ($items) => $items->groupBy('period_title'));

        $navItems = MenuItem::activeTree();

        $title = 'Financial Reports';

        // Banner image
        $banner = HeroSlide::with('media')
            ->where('is_active', true)->where('key', 'financial-reports')
            ->first();

        $bg = $banner?->getFirstMediaUrl('image', 'desktop')
            ?: $banner?->getFirstMediaUrl('image')
                ?: asset('assets/images/banner/default.webp');

        return view('livewire.web.financial-reports', compact('title', 'reportsByYear', 'bg'))
            ->layout('layouts.template-1', compact('navItems', 'title'));
    }
}
