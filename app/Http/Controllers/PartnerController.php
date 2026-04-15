<?php

namespace App\Http\Controllers;

use App\Models\Partner;

class PartnerController extends Controller
{
    public function index()
    {
        $partners = Partner::where('is_published', true)
                    ->latest('published_at')
                    ->get();

        return view('partners.index', compact('partners'));
    }

    public function show($slug)
    {
        $partner = Partner::where('slug', $slug)
                    ->where('is_published', true)
                    ->firstOrFail();

        return view('partners.show', compact('partner'));
    }
}
