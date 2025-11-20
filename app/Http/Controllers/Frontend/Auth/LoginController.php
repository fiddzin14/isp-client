<?php

namespace App\Http\Controllers\Frontend\Auth;

use App\Events\Frontend\Auth\UserLoggedIn;
use App\Events\Frontend\Auth\UserLoggedOut;
use App\Exceptions\GeneralException;
use App\Helpers\Auth\SocialiteHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Frontend\Auth\LoginRequest;
use App\Repositories\Frontend\Auth\UserSessionRepository;
use Arcanedev\NoCaptcha\Rules\CaptchaRule;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Class LoginController.
 */
class LoginController extends Controller
{
    use AuthenticatesUsers;

    //default credentials is email
    protected $login_type = 'email';

    /**
     * Where to redirect users after login.
     *
     * @return string
     */
    public function redirectPath()
    {
        return route(home_route());
    }

    /**
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function showLoginForm()
    {
        return view('frontend.pages.auth.login')->with('socialite_links', (new SocialiteHelper())->getSocialLinksAsArray());
    }

    /**
     * Get the login username to be used by the controller.
     *
     * @return string
     */
    public function username()
    {
        return 'account';
    }

    /**
     * Validate the user login request.
     *
     * @param  \Illuminate\Http\Request  $request
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    protected function validateLogin(Request $request)
    {
        if (config('main.captcha_status.login_form')) {
            $request->validate([
                'account' => 'required|string',
                'password' => 'required|string',
                'g-recaptcha-response' => ['required', new CaptchaRule],
            ]);
        } else {
            $request->validate([
                'account' => 'required|string',
                'password' => 'required|string',
            ]);
        }
    }

    /**
     * The user has been authenticated.
     *
     * @param Request $request
     * @param         $user
     *
     * @throws GeneralException
     * @return \Illuminate\Http\RedirectResponse
     */
    protected function authenticated(Request $request, $user)
    {
        // Check to see if the users account is confirmed and active
        if (! $user->isConfirmed()) {
            Auth::logout();

            // If the user is pending (account approval is on)
            if ($user->isPending()) {
                return redirect()->route('frontend.auth.login')->withFlashWarning(__('exceptions.frontend.auth.confirmation.pending'));
            }

            // Otherwise see if they want to resent the confirmation e-mail

            // throw new GeneralException(__('exceptions.frontend.auth.confirmation.resend', ['url' => route('frontend.auth.account.confirm.resend', e($user->{$user->getUuidName()}))]));
            // return redirect()->back()->withFlashWarning(__('exceptions.frontend.auth.confirmation.resend', ['url' => route('frontend.auth.account.confirm.resend', e($user->{$user->getUuidName()}))]));
            return redirect()->route('frontend.auth.login')->withFlashWarning(__('exceptions.frontend.auth.confirmation.email_unconfirmed'));
        }

        if (! $user->isActive()) {
            Auth::logout();

            // throw new GeneralException(__('exceptions.frontend.auth.deactivated'));
            return redirect()->back()->withFlashWarning(__('exceptions.frontend.auth.deactivated'));
        }

        event(new UserLoggedIn($user));

        // If only allowed one session at a time
        if (config('access.users.single_login')) {
            app()->make(UserSessionRepository::class)->clearSessionExceptCurrent($user);
        }

        return redirect()->intended($this->redirectPath());
        // return redirect()->to($this->redirectPath()); //force to dashboard
    }

    /**
     * Log the user out of the application.
     *
     * @param Request $request
     *
     * @return \Illuminate\Http\Response
     */
    public function logout(Request $request)
    {
        // Remove the socialite session variable if exists
        if (app('session')->has(config('access.socialite_session_name'))) {
            app('session')->forget(config('access.socialite_session_name'));
        }

        // Fire event, Log out user, Redirect
        event(new UserLoggedOut($request->user()));

        // Laravel specific logic
        $this->guard()->logout();
        $request->session()->invalidate();

        return redirect()->route('frontend.index');
    }

    /**
     * Handle a login request to the application.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Http\Response|\Illuminate\Http\JsonResponse
     */
    public function login(Request $request)
    {
        $this->validateLogin($request);

        // If the class is using the ThrottlesLogins trait, we can automatically throttle
        // the login attempts for this application. We'll key this by the username and
        // the IP address of the client making these requests into this application.
        if ($this->hasTooManyLoginAttempts($request)) {
            $this->fireLockoutEvent($request);

            return $this->sendLockoutResponse($request);
        }

        if ($this->attemptLogin($request)) {
            return $this->sendLoginResponse($request);
        }

        // If the login attempt was unsuccessful we will increment the number of attempts
        // to login and redirect the user back to the login form. Of course, when this
        // user surpasses their maximum number of attempts they will get locked out.
        $this->incrementLoginAttempts($request);

        return $this->sendFailedLoginResponse($request);
    }

    /**
     * Get the failed login response instance.
     *
     * @param  \Illuminate\Http\Request  $request
     * @throws ValidationException
     * @return \Symfony\Component\HttpFoundation\Response
     */
    protected function sendFailedLoginResponse(Request $request)
    {
        return redirect(route('frontend.auth.login'))->withFlashWarning(trans('auth.failed'));
    }

    public function beforeLogin(LoginRequest $request)
    {
        return $this->login($request);
    }

    /**
     * check credentials input, is it email or username?
     * @param  Request $request
     * @return \Illuminate\Http\Request
     */
    protected function credentials(Request $request)
    {
        // triple validation type
        if ((filter_var($request->input($this->username()), FILTER_VALIDATE_EMAIL) == true) && config('access.users.enable_login_by_email')) {
            $field = 'email';
        } elseif ((preg_match('/\+(62)8[0-9]{8,12}$/', $request->input($this->username())) == 1) && (config('access.users.enable_login_by_phone'))) {
            $field = 'phone';
        } elseif (config('access.users.enable_login_by_username')) {
            $field = 'username';
        } else {
            //Default Login field
            $field = 'email';
        }

        $this->login_type = $field;

        $request->merge([$field => $request->input($this->username())]);

        return $request->only($field, 'password');
    }
}
