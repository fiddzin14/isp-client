<?php

namespace App\Http\Controllers\Api\Auth;

use App\Events\Api\Auth\UserPasswordReset;
use App\Http\Controllers\Controller;
use App\Repositories\Api\Auth\UserRepository;
use Illuminate\Foundation\Auth\ResetsPasswords;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Validator;

/**
 * Class ResetPasswordController.
 */
class ResetPasswordController extends Controller
{
    use ResetsPasswords;

    /**
     * @var UserRepository
     */
    protected $user;

    /**
     * ResetPasswordController constructor.
     *
     * @param UserRepository $user
     */
    public function __construct(UserRepository $user)
    {
        $this->user = $user;
    }

    /**
     * Display the password reset view for the given token.
     *
     * If no token is present, display the link request form.
     *
     * @param string|null $token
     *
     * @return \Illuminate\Http\Response
     */
    public function reset($token, Request $request)
    {
        $rules = [
            'password' => 'required|string|min:6|confirmed',
            'token' => 'required|string',
        ];

        $messages = [
            //
        ];

        $request->merge(['token' => $token]);
        $validation = Validator::make($request->all(), $rules, $messages);

        if ($validation->fails()) {
            $errors = $validation->errors();

            return jsonResponse(642, trans('api.http_code.642'), $errors, 200);
        }

        $response = $this->broker()->reset(
            $this->credentials($request),
            function ($user, $password) {
                $this->resetPassword($user, $password);
            }
        );

        if (config('access.users.single_login')) {
            auth()->logoutOtherDevices($request->password);
        }

        // If the password was successfully reset, we will redirect the user back to
        // the application's home authenticated view. If there is an error we can
        // redirect them back to where they came from with their error message.
        // $response === Password::PASSWORD_RESET;
        //     ? $this->sendResetResponse($response)
        //     : $this->sendResetFailedResponse($request, $response);

        try {
            if ($response == Password::PASSWORD_RESET) {
                return jsonResponse(620, trans('passwords.reset'), null, 200);
            }

            return jsonResponse(642, trans('passwords.reset_fail'), null, 200);
        } catch (\Exception $e) {
            return jsonResponse(642, trans('passwords.reset_fail'), null, 200);
        }

        return jsonResponse(642, trans('passwords.token'), null, 200);
    }

    /**
     * Reset the given user's password.
     *
     * @param  \Illuminate\Contracts\Auth\CanResetPassword  $user
     * @param  string  $password
     */
    protected function resetPassword($user, $password)
    {
        $user->password = $password;
        $user->password_changed_at = now();
        $user->save();
        event(new UserPasswordReset($user));
    }
}
