<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TkjController extends Controller
{
    public function index () {

        $TKJMain = 'TKJ-Main.jpg';
        $TKJperbaikan = 'perbaikan_unit_komputer.jpg';
        $TKJinstalasiJaringan = 'InstalasiJaringan.jpg';
        $TKJpemasanganCCTV = 'PemasanganCCTV.jpg';

        
        return view('Business_Center.tkj', compact('TKJMain', 'TKJperbaikan', 'TKJinstalasiJaringan', 'TKJpemasanganCCTV',));
    }
}
