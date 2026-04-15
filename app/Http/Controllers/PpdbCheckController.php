<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PpdbCheckController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth.ppdb');
    }

    public function index()
    {
        $user = Auth::guard('ppdb')->user();
        $biodata = $user->biodata;
        $files = $user->files;
        $status = $user->status;
        return view('ppdb.cekulang', compact('user','biodata','files','status'));
    }

    // optional endpoint to mark cek_ulang completed client-side (here we just redirect)
    public function submit(Request $request)
    {
        // user confirms data; no DB change required - admin will review later
        return redirect()->route('ppdb.review')->with('success','Permintaan peninjauan terkirim.');
    }
}
