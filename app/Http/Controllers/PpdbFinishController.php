<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PpdbFinishController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth.ppdb');
    }

    public function index()
    {
        $user = Auth::guard('ppdb')->user();
        return view('ppdb.selesai', compact('user'));
    }
}
