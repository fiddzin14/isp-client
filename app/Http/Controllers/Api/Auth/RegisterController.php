<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Repositories\Api\Auth\UserRepository;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Validator;

/**
 * Class RegisterController.
 */
class RegisterController extends Controller
{
    /**
     * @var UserRepository
     */
    protected $user;

    /**
     * RegisterController constructor.
     *
     * @param UserRepository $user
     */
    public function __construct(UserRepository $user)
    {
        $this->user = $user;
    }

    /**
     * @param RegisterRequest $request
     *
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector
     */
    public function register(Request $request)
    {
        $rules = [
            'first_name' => 'required|string|max:191',
            'last_name' => 'required|string|max:191',
            'email' => ['required', 'string', 'email', 'max:191', Rule::unique('users')],
            'username' => ['required', 'alpha_num', 'min:6', 'max:50',
                Rule::unique('users')->where(function ($query) use ($request) {
                    return $query->where('email', '<>', $request->get('email'));
                }), ],
            'phone' => ['required', 'min:8', 'max:15',
                Rule::unique('users')->where(function ($query) {
                    return $query->where('email', '<>', request()->get('email'))->where('username', '<>', request()->get('username'));
                }), 'regex:/\+(62)8[0-9]{8,12}$/u', ],
            'password' => 'required|string|min:6|confirmed',
        ];

        $messages = [
            //
        ];

        $validation = Validator::make($request->all(), $rules, $messages);

        if ($validation->fails()) {
            $errors = $validation->errors();

            return jsonResponse(642, trans('api.http_code.642'), $errors, 200);
        }

        //is new registration allowed?
        if (! config('access.registration')) {
            return jsonResponse(651, trans('auth.registration_disabled'), null, 200);
        }

        if (config('access.users.confirm_email') || config('access.users.confirm_phone') || config('access.users.requires_approval')) {
            try {
                $this->user->register($request->only('first_name', 'last_name', 'email', 'password', 'username', 'phone'));
                $message = trans('auth.confirmation.created_confirm');

                if (config('access.users.confirm_phone') == true) {
                    $message = $message.trans('auth.confirmation.created_confirm_phone');
                }

                if (config('access.users.confirm_email') == true) {
                    $message = $message.trans('auth.confirmation.created_confirm_email');
                }

                return jsonResponse(620, (config('access.users.requires_approval') ? trans('auth.confirmation.created_pending') : $message), null, 200);
            } catch (\Exception $e) {
                \Log::debug('Gagal Registrasi User Baru.'.$e->getMessage());

                return jsonResponse(644, trans('auth.unknown'), null, 200);
            }
        } else {
            try {
                $this->user->register($request->only('first_name', 'last_name', 'email', 'password', 'username', 'phone'));
                $message = '';
            } catch (\Exception $e) {
                \Log::debug('Gagal Registrasi User Baru.'.$e->getMessage());

                return jsonResponse(644, trans('auth.unknown'), null, 200);
            }

            return jsonResponse(620, trans('auth.confirmation.success'), null, 200);
        }
    }
}
