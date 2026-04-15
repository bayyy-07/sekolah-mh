<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Logoset;

class KontakController extends Controller
{
    public function index()
    {
        $logoset = Logoset::where('is_published', true)->first();
        $bgImage = 'SMK_AM.png';

        return view('kontak.index', compact('logoset', 'bgImage'));
    }
}
