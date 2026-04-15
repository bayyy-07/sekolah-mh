<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Logoset;

class HloginController extends Controller
{
     public function index()
    {
        $logoset = Logoset::where('is_published', true)->first();
        $bgImage = 'bg_sekolah.png';

        return view('hlogin.index', compact('logoset', 'bgImage'));
    }
}
