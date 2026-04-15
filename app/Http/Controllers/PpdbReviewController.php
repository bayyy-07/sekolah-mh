<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PpdbReviewController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth.ppdb');
    }

    public function index()
    {
        $user = Auth::guard('ppdb')->user();
        $status = $user->status;
        return view('ppdb.review', compact('user','status'));
    }
}
