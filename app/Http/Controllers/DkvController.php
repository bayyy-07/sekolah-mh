<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DkvController extends Controller
{
    public function index () {

        $DKVMain = 'DKV-Main.jpg';
        $DKVPercetakanBannerPoster = 'PercetakanBanner&Poster.jpg';
        $DKVDesainMediaPromosi = 'DesainMediaPromosi.jpg';
        $DKVEditingFotoVideo = 'EditingFoto&Video.jpg';

        
       
        return view('Business_Center.dkv', compact('DKVMain', 'DKVPercetakanBannerPoster', 'DKVDesainMediaPromosi', 'DKVEditingFotoVideo',));
    }
}
