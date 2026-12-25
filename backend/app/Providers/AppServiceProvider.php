<?php

namespace App\Providers;

use App\Support\Directory;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

/** The address of the site behind a proxy with HTTPS, and the limit of the exports, which are the heavy requests here. */
class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        if (str_starts_with((string) config('app.url'), 'https://')) {
            URL::forceRootUrl(config('app.url'));
            URL::forceScheme('https');
        }

        RateLimiter::for('exports', fn (Request $request) => Limit::perMinute(config('demo.exports_per_minute'))
            ->by($request->ip())
            ->response(fn () => $request->expectsJson()
                ? response()->json(['message' => 'Too many exports. Wait a minute and try again.'], 429)
                : redirect()->route('employees.index', $request->only(Directory::FILTERS))->with('error', 'Too many exports. Wait a minute and try again.')));
    }
}
