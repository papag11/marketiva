<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;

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
        // Rate limiter public report
        RateLimiter::for('public-report', function (Request $request) {
            return [
                Limit::perMinute(5)->by($request->ip()),
                Limit::perHour(20)->by($request->ip()),
            ];
        });

        // Rate limiter marketplace write
        RateLimiter::for('marketplace-write', function (Request $request) {
            $key = $request->user()?->id
                ? 'user:' . $request->user()->id
                : 'ip:' . $request->ip();

            return [
                Limit::perMinute(60)->by($key),
                Limit::perMinute(12)->by($key . '|' . $request->path()),
            ];
        });

        // Force HTTPS in production
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        // Handle proxy HTTPS
        if (request()->server->has('HTTP_X_FORWARDED_PROTO')) {
            if (request()->server->get('HTTP_X_FORWARDED_PROTO') === 'https') {
                URL::forceScheme('https');
            }
        }
    }
}