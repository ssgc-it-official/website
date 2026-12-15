<?php

namespace App\Livewire\Web;

use App\Models\Board;
use App\Models\HeroSlide;
use App\Models\MenuItem;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class BoardOfDirectors extends Component
{

    /**
     * @return Factory|View
     */
    public function render(): Factory|View
    {
        $navItems = MenuItem::activeTree();

        $title = 'Board of Directors';

        $directors = Board::all();

        // Banner image
        $banner = HeroSlide::with('media')
            ->where('is_active', true)->where('key', 'board')
            ->first();

        $bg = $banner?->getFirstMediaUrl('image', 'desktop')
            ?: $banner?->getFirstMediaUrl('image')
                ?: asset('assets/images/banner/default.webp');

        return view('livewire.web.board-of-directors', compact('title', 'directors', 'bg'))
            ->layout('layouts.template-1', compact('navItems', 'title'));
    }
}
