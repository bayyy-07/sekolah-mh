<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Logoset;

class HdaftarController extends Controller
{
     public function index()
    {
        $logoset = Logoset::where('is_published', true)->first();
        $bgImage = 'bg_sekolah.png';

        return view('hdaftar.index', compact('logoset', 'bgImage'));
    }
}
