<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Response;

class CheckForDemoMode
{
    /**
     * @var array
     */
    protected $disallowed_get = [
        'confirm',
        'unconfirm',
        'mark/0',
        'mark/1',
        'clear-session',
    ];

    protected $allowed_post = [
        'auth/login',
        'auth/logout',
        'admin/auth/user/get',
        'admin/auth/role/get',
        'admin/notification/tb-data',
    ];

    protected $is_allowed;

    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        if (config('main.demo_mode_status')) {
            // Block all login requests that are not login or logout
            if ($request->isMethod('post') || $request->isMethod('patch') || $request->isMethod('delete') || $request->isMethod('put')) {
                $this->is_allowed = false;
                $allowed_post_coll = collect($this->allowed_post);

                foreach ($allowed_post_coll as $item) {
                    if ($request->path() == $item) {
                        $this->is_allowed = true;
                        break;
                    }
                }
                // abort_if(! ($this->is_allowed), Response::HTTP_UNAUTHORIZED);
                abort_if(! ($this->is_allowed), 423);
            }

            // Block any other specific get requests that may alter data
            if ($request->isMethod('get')) {
                collect($this->disallowed_get)
                    ->each(function ($item) use ($request) {
                        if (strpos($request->path(), $item) !== false) {
                            // abort(Response::HTTP_UNAUTHORIZED);
                            abort(423);
                        }
                    });
            }
        }

        return $next($request);
    }
}
