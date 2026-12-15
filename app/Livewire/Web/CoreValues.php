<?php

namespace App\Livewire\Web;

use App\Models\HeroSlide;
use App\Models\MenuItem;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class CoreValues extends Component
{
    /**
     * @return Factory|View
     */
    public function render(): Factory|View
    {
        $navItems = MenuItem::activeTree();

        $title = 'Core Values';

	// Banner record
	$banner = HeroSlide::with('media')
		->where('is_active', true)
		->where('key', 'core-values')
		->first();

	// Get all media from the image collection
	$media = $banner?->getMedia('image') ?? collect();

	// First image as background
	$bg = $media->first()?->getUrl('desktop')
		?: $media->first()?->getUrl()
		?: asset('assets/images/banner/default.webp');

	// Remaining images
	$mediaImgs = HeroSlide::with('media')
		->where('is_active', true)
		->where('key', 'core-values-img')
		->get();

	return view('livewire.web.core-values', compact('title', 'bg', 'mediaImgs'))
		->layout('layouts.template-1', compact('navItems', 'title'));
	}
}
