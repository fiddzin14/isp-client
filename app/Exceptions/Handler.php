<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\Exceptions\ThrottleRequestsException;
use Laravel\Passport\Exceptions\OAuthServerException;
use Spatie\Permission\Exceptions\UnauthorizedException;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Throwable;

/**
 * Class Handler.
 */
class Handler extends ExceptionHandler
{
    /**
     * A list of the exception types that are not reported.
     *
     * @var array
     */
    protected $dontReport = [
        GeneralException::class,
        OAuthServerException::class,
        TokenException::class,
    ];

    /**
     * A list of the inputs that are never flashed for validation exceptions.
     *
     * @var array
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Report or log an exception.
     *
     * @param  \Throwable  $exception
     *
     * @throws \Exception
     */
    // public function report(Throwable $exception)
    // {
    //     parent::report($exception);
    // }

    /**
     * Report or log an exception.
     *
     * @param Exception $exception
     *
     * @throws Exception
     * @return mixed|void
     */
    // public function report(Exception $exception)
    // {
    //     parent::report($exception);
    // }

    /**
     * Render an exception into an HTTP response.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Throwable  $exception
     * @throws \Throwable
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function render($request, Throwable $exception)
    {
        if ($request->hasHeader('X-Language')) {
            \App::setLocale($request->header('X-Language'));
        }

        if ($exception instanceof OAuthServerException) {
            return jsonResponse('650', __('auth.failed'), [], 200);
        }

        if ($exception instanceof TokenException) {
            return jsonResponse('650', trans($exception->getMessage()), [], 200);
        }

        if ($exception instanceof UnauthorizedException) {
            return redirect()
                ->route(home_route())
                ->withFlashDanger(__('auth.general_error'));
        }

        // All instances of ModelNotFoundException and  NotFoundHttpException for JSON Request are responded with JSON error
        if ($exception instanceof ModelNotFoundException && $request->expectsJson()) {
            return response()->json([
                'status' => 'error',
                'message' => __('api.http_code.404'),
            ], 404);
        }

        if (($exception instanceof NotFoundHttpException) && $request->expectsJson()) {
            return response()->json([
                'status' => 'error',
                'message' => __('api.http_code.404'),
            ], 404);
        }

        if (($exception instanceof ThrottleRequestsException) && $request->expectsJson()) {
            return response()->json([
                'status' => 'error',
                'message' => __('api.http_code.429'),
            ], 429);
        }

        if ($exception instanceof MethodNotAllowedHttpException) {
            if ($request->expectsJson()) {
                return response()->json([
                    'status' => 'error',
                    'message' => __('api.http_code.405'),
                ], 405);
            }

            return redirect()->route(home_route())->withFlashDanger(__('api.http_code.405'));
        }

        return parent::render($request, $exception);
    }

    /**
     * @param \Illuminate\Http\Request $request
     * @param AuthenticationException  $exception
     *
     * @return \Illuminate\Http\JsonResponse|\Illuminate\Http\RedirectResponse
     */
    protected function unauthenticated($request, AuthenticationException $exception)
    {
        return $request->expectsJson()
            ? response()->json(['status' => 'error', 'message' => __('api.http_code.401')], 401)
            : redirect()->guest(route('frontend.auth.login'));
    }
}
