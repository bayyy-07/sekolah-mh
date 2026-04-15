<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Logoset;

class LppdbController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth.ppdb'); // ← WAJIB pakai ini
    }

    public function index()
    {
        $logoset = Logoset::where('is_published', true)->first();
         $bgImagePPDB = 'SMK_AM.png';
        $bgAwan = 'awan.png';
        $bgAwan2 = 'awan2.png';
        $user = Auth::guard('ppdb')->user(); // ← WAJIB guard PPDB

        return view('ppdb.dashboard', compact('user', 'logoset', 'bgImagePPDB'));
    }
}
