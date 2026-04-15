<?php

namespace App\Http\Controllers;
use App\Models\Logoset;
use Illuminate\Http\Request;

class KontakBscController extends Controller
{
    public function index()
    {
        $logoset = Logoset::where('is_published', true)->first();
        $bgImage = 'SMK_AM.png';

        return view('Business_Center.kontakbsc', compact('logoset', 'bgImage'));
    }
}
