<?php

namespace App\Http\Controllers;

use App\Models\Logoset;

class AlurpenController extends Controller
{
    public function index()
    {
        $logoset = Logoset::where('is_published', true)->first();
        $bgImagePPDB = 'SMK_AM.png';
        $bgAwan = 'awan.png';
        $bgAwan2 = 'awan2.png';
        return view('alur-pendaftaran.index', compact('logoset', 'bgImagePPDB'));
    }
}
