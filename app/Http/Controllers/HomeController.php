<?php

namespace App\Http\Controllers;

use App\Models\HeroSlide;
use App\Models\MediaPost;
use App\Models\MenuItem;

class HomeController extends Controller
{
    public function index()
    {

        $navItems = MenuItem::activeTree();

        $news = MediaPost::with('category')->where('category_id', 6)->latest()->take(3)->get();
        $events = MediaPost::with('category')->where('category_id', 5)->latest()->take(3)->get();

        // Banner slides from the database
        $slides = HeroSlide::with('media')
            ->where('is_active', true)->where('key','home-banner')
            ->orderBy('sort')
            ->get();

        // Feature cards stay static (no CMS for them)
        $features = [
            ['icon' => 'assets/images/banner/icon-07.svg', 'title' => 'Pay or View Bill',        'text' => 'A well-maintained network built around safety standards.'],
            ['icon' => 'assets/images/banner/icon-08.svg', 'title' => 'Register for e-bill',     'text' => 'Report issues online or by phone and track their progress.'],
            ['icon' => 'assets/images/banner/icon-09.svg', 'title' => '24/7 Emergency Helpline', 'text' => 'Gas leak or emergency? Call 1199 at any hour.'],
        ];

        return view('web.home', compact('navItems', 'news', 'events', 'slides', 'features'));
    }

    public function profile()
    {
        $navItems = MenuItem::activeTree();

        return view('web.profile', compact('navItems'));
    }
}
