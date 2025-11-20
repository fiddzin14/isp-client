<?php

namespace App\Http\Middleware;

use Closure;

/**
 * Class ApiLocaleMiddleware.
 */
class ApiLocaleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param \Illuminate\Http\Request $request
     * @param \Closure                 $next
     *
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        // Locale is enabled and valid to be changed
        if (config('locale.status') && $request->hasHeader('X-Language') && array_key_exists($request->header('X-Language'), config('locale.languages'))) {
            app()->setLocale($request->header('X-Language'));
        }

        return $next($request);
    }
}
