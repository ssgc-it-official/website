<?php

namespace App\Livewire\Web;

use App\Models\HeroSlide;
use App\Models\MenuItem;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class BillPaymentOptions extends Component
{
    public function render(): Factory|View
    {
        $navItems = MenuItem::activeTree();

        $title = 'Bill Payment Options';

        // Banner image
        $banner = HeroSlide::with('media')
            ->where('is_active', true)->where('key', 'bill-payment-options')
            ->first();

        $bg = $banner?->getFirstMediaUrl('image', 'desktop')
            ?: $banner?->getFirstMediaUrl('image')
                ?: asset('assets/images/banner/default.webp');

        return view('livewire.web.bill-payment-options', compact('title', 'bg'))
            ->layout('layouts.template-1', compact('navItems', 'title'));
    }
}
