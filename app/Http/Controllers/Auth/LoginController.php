<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use App\Models\PpdbUser;

class LoginController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email:rfc,dns',
            'password' => 'required|string|min:8',
        ]);

        $key = Str::lower($request->email).'|'.$request->ip();

        if (RateLimiter::tooManyAttempts($key, 3)) {
            $seconds = RateLimiter::availableIn($key);
            throw ValidationException::withMessages([
                'email' => "Terlalu banyak percobaan. Coba lagi dalam $seconds detik."
            ]);
        }

        $user = PpdbUser::where('email', strtolower($request->email))->first();

        if (!$user || !password_verify($request->password, $user->password)) {
            RateLimiter::hit($key, 60);
            throw ValidationException::withMessages([
                'email' => 'Email atau password salah.'
            ]);
        }

        RateLimiter::clear($key);

        Auth::guard('ppdb')->login($user, true);

        $request->session()->regenerate();

        $user->update(['last_login_at' => now()]);

        return redirect()->route('ppdb.dashboard');
    }

    public function logout(Request $request)
{
    // Logout hanya guard PPDB
    Auth::guard('ppdb')->logout();

    // Hapus hanya session login untuk user PPDB (bukan session global)
    $request->session()->forget('login_ppdb');

    // Regenerate token agar tetap aman
    $request->session()->regenerateToken();

    return redirect()->route('hlogin')
        ->with('status', 'Logout berhasil.');
}

}
