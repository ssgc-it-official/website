<?php

namespace App\Http\Controllers;

use App\Models\MediaCategory;
use App\Models\MediaPost;
use App\Models\MenuItem;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {

        $navItems = MenuItem::activeTree();
        $news =  MediaPost::with('category')->where('category_id', 6)
            ->latest()
            ->take(3)
            ->get();
        $events =  MediaPost::with('category')->where('category_id', 5)
            ->latest()
            ->take(3)
            ->get();
        return view('web.home', compact('navItems', 'news','events'));
    }

    public function profile()
    {
        $navItems = MenuItem::activeTree();
        return view('web.profile', compact('navItems'));
    }
}
