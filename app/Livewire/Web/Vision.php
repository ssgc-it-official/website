<?php

namespace App\Livewire\Web;

use App\Models\MenuItem;
use App\Models\HeroSlide;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class Vision extends Component
{
    /**
     * @return Factory|View
     */
    public function render(): Factory|View
    {
        $navItems = MenuItem::activeTree();

		// Banner image
        $banner = HeroSlide::with('media')
            ->where('is_active', true)->where('key','vision-mission')
            ->first();


        $title = 'Vison & Mission';

        return view('livewire.web.vision', compact('banner', 'title'))
            ->layout('layouts.template-1', compact('navItems', 'title'));
    }
}
