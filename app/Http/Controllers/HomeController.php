<?php

namespace App\Http\Controllers;

use App\Models\DocumentSection;
use App\Models\HeroSlide;
use App\Models\MediaPost;
use App\Models\MenuItem;

class HomeController extends Controller
{
    public function index()
    {

        $navItems = MenuItem::activeTree();

        $news = MediaPost::with('category')->where('category_id', 6)->orderBy('published_at')->get();
        $events = MediaPost::with('category')->where('category_id', 5)->orderBy('published_at')->get();

        // Banner slides from the database
        $slides = HeroSlide::with('media')
            ->where('is_active', true)->where('key', 'home-banner')
            ->orderBy('sort')
            ->get();
        $commitments = HeroSlide::with('media')
            ->where('is_active', true)->where('key', 'home-our-commitment')
            ->orderBy('sort')
            ->get();
        $videos = HeroSlide::with('media')
            ->where('is_active', true)->where('key', 'home-video')
            ->get();

        // Feature cards stay static (no CMS for them)
        $features = [
            ['icon' => 'assets/images/icons/sms-updates.webp', 'title' => 'Subscribe for SMS Updates',        'text' => 'Send SUB to 9202 to receive billing and payment updates via SMS.'],
            ['icon' => 'assets/images/icons/e-bill.webp', 'title' => 'Register for e-bill',     'text' => 'Report issues online or by phone and track their progress.'],
            ['icon' => 'assets/images/icons/customer-connect-app.webp', 'title' => 'Customer Connect App', 'text' => 'Download our mobile app.'],
        ];

        return view('web.home', compact('navItems', 'news', 'events', 'slides', 'features', 'commitments', 'videos'));
    }

    public function profile()
    {
        $navItems = MenuItem::activeTree();

        return view('web.profile', compact('navItems'));
    }
    public function capacityInformation()
    {
        $navItems = MenuItem::activeTree();
        return view('web.capacity-information', compact('navItems'));
    }
}
