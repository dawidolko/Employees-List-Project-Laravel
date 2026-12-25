<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * The public demo (config/demo.php) only shows data: any request that could
 * change something is refused, so a form added later stays closed there, and
 * search engines are kept out until DEMO_INDEX is on. Outside the demo it does
 * nothing.
 */
class DemoMode
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! config('demo.enabled')) {
            return $next($request);
        }

        abort_unless($request->isMethodSafe(), 403);
        $response = $next($request);

        if (! config('demo.index')) {
            $response->headers->set('X-Robots-Tag', 'noindex, nofollow');
        }

        return $response;
    }
}
