<?php

namespace App\Http\Middleware;

use Closure;

class CheckForUnderConstructionMode
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        if (config('main.coming_soon_status')) {
            if ($request->path() != 'coming-soon') {
                return redirect()->route('coming-soon');
            }
        } else {
            if ($request->path() == 'coming-soon') {
                return redirect('/');
            }
        }

        return $next($request);
    }
}
