<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Logoset;

class PpdbController extends Controller
{
    public function index()
    {
        $logoset = Logoset::where('is_published', true)->first();


        $bgImage = 'SMK_AM.png';
        $bgAwan = 'awan.png';
        $bgAwan2 = 'awan2.png';
        return view('ppdb.index', compact('logoset', 'bgImage'));
    }
}
