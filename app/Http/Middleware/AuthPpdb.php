<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthPpdb
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::guard('ppdb')->check()) {
            return redirect()->route('hlogin')
                ->withErrors(['email' => 'Silakan login terlebih dahulu.']);
        }

        return $next($request);
    }
}
