<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Models\Post;
use App\Models\Partner;
use App\Models\Logoset;
use App\Models\AlumniReview;


class HomeController extends Controller
{
    public function index()
    {
        $page = Page::where('slug', 'home')->where('is_published', true)->first();
        $posts = Post::where('is_published', true)->latest('published_at')->take(6)->get();
        $partners = Partner::where('is_published', true)->latest('published_at')->take(6)->get();
        $reviews = AlumniReview::where('is_active', true)->get();



        $logoset = Logoset::where('is_published', true)->first(); // ambil satu logo aktif
        $bgImage = 'SMK_AM.png';
        $bgAwan = 'awan.png';
        $bgAwan2 = 'awan2.png';

        return view('home', compact('page', 'posts', 'logoset', 'bgImage', 'partners', 'reviews'));
    }
}
