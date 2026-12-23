<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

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
        // Contact form: 5 per visitor every 10 minutes, plus a site-wide cap.
        // The site-wide cap still holds if a bot fakes its IP (X-Forwarded-For) or rotates IPs.
        RateLimiter::for('enquiries', fn (Request $request) => [
            Limit::perMinutes(10, 5)->by('ip:'.$request->ip()),
            Limit::perHour(40)->by('all'),
        ]);
    }
}
