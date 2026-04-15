<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Schema;
use Illuminate\Contracts\Http\Kernel;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use App\Models\Logoset;
use App\Models\Page;
use App\Http\Middleware\SecurityHeaders;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // =========================
        // Bagian view sharing
        // =========================

        // Default values
        $logosets = null;
        $bgImage = asset('images/school.jpg');

        
        if (
            Schema::hasTable('logosets') &&
            Schema::hasColumn('logosets', 'is_published') &&
            Schema::hasTable('pages') &&
            Schema::hasColumn('pages', 'is_published')
        ) {
            $logosets = Logoset::where('is_published', true)->first() ?? new Logoset(['image' => 'default-logo.png']);


            $page = Page::where('slug', 'home')
                ->where('is_published', true)
                ->first();

            if ($page && $page->image) {
                $bgImage = asset('storage/' . $page->image);
            }
        }

       View::share([
    'logoset' => $logosets, 
    'bgImage' => $bgImage,
]);


        // =========================
        // Rate limiter
        // =========================
        RateLimiter::for('login', function (Request $request) {
            return Limit::perMinute(5)->by($request->email . $request->ip());
        });

    
    }
}
