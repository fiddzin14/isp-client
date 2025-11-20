<?php

namespace App\Http\Controllers\Api\Auth;

use App\Events\Api\Auth\UserConfirmed;
use App\Events\Api\Auth\UserPhoneConfirmed;
use App\Http\Controllers\Controller;
use App\Models\Auth\User;
use App\Notifications\Api\Auth\UserNeedsConfirmation;
use App\Notifications\Api\Auth\UserNeedsSmsConfirmation;
use App\Repositories\Api\Auth\UserRepository;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Validator;

/**
 * Class ConfirmAccountController.
 */
class ConfirmAccountController extends Controller
{
    /**
     * @var UserRepository
     */
    protected $user;

    /**
     * ConfirmAccountController constructor.
     *
     * @param UserRepository $user
     */
    public function __construct(UserRepository $user)
    {
        $this->user = $user;
    }

    /**
     * @param $token
     *
     * @return mixed
     */
    public function confirm($token)
    {
        if ($token != null) {
            try {
                $this->user->confirmAccount($token);
                // event(new UserConfirmed($this->user));
                return jsonResponse(620, trans('auth.confirmation.success_email'), null, 200);
            } catch (\Exception $e) {
                return jsonResponse(642, $e->getMessage(), null, 200);
            }
        }

        return jsonResponse(642, trans('auth.confirmation.not_found'), null, 200);
    }

    /**
     * @param $token
     *
     * @return mixed
     */
    public function confirmPhone(Request $request)
    {
        $rules = [
            'phone' => ['required', 'min:8', 'max:15', 'regex:/\+(62)8[0-9]{8,12}$/u'],
            'code' => 'required|string|min:4|max:8',
        ];

        $validation = Validator::make($request->all(), $rules);

        if ($validation->fails()) {
            $errors = $validation->errors();

            return jsonResponse(642, trans('api.http_code.642'), $errors, 200);
        }

        $code = $request->get('code');
        $phone = $request->get('phone');

        // cek token/kode dan expire date baru di konfirm
        if ($code != null) {
            try {
                $this->user->confirmPhone($phone, $code);
                // event(new UserPhoneConfirmed($this->user));
                return jsonResponse(620, trans('auth.confirmation.success_phone'), null, 200);
            } catch (\Exception $e) {
                return jsonResponse(642, $e->getMessage(), null, 200);
            }
        }

        return jsonResponse(642, trans('auth.confirmation.not_found'), null, 200);
    }

    /**
     * @param $user
     *
     * @return mixed
     */
    public function sendConfirmationEmail(Request $request)
    {
        $rules = [
            'email' => 'required|email|min:6',
        ];

        $validation = Validator::make($request->all(), $rules);

        if ($validation->fails()) {
            $errors = $validation->errors();

            return jsonResponse(642, trans('api.http_code.642'), $errors, 200);
        }

        $user = $this->user->findByEmail($request->input('email'));

        if ($user != null) {
            if ($user->confirmed == 1) {
                return jsonResponse(620, trans('auth.confirmation.already_confirmed'), null, 200);
            }
            $user->notify(new UserNeedsConfirmation($user->confirmation_code));

            return jsonResponse(620, trans('auth.confirmation.resent'), null, 200);
        }
        // no user found
        return jsonResponse(644, trans('auth.user_not_found'), null, 200);
    }

    /**
     * @param $user
     *
     * @return mixed
     */
    public function sendConfirmationSms(Request $request)
    {
        $rules = [
            'phone' => ['required', 'min:8', 'max:15', 'regex:/\+(62)8[0-9]{8,12}$/u'],
        ];

        $validation = Validator::make($request->all(), $rules);

        if ($validation->fails()) {
            $errors = $validation->errors();

            return jsonResponse(642, trans('api.http_code.642'), $errors, 200);
        }

        $user = $this->user->findByPhone($request->input('phone'));

        if ($user != null) {
            if ($user->phone_confirmed == 1) {
                return jsonResponse(620, trans('auth.confirmation.already_confirmed'), null, 200);
            }

            $now = Carbon::now();

            if ($now <= $user->phone_confirmation_expired_at) {
                return jsonResponse(644, trans('auth.confirmation.woles_please', ['time' => $user->phone_confirmation_expired_at->format('H:i')]), null, 200);
            }
            $pin = $this->user->generatePin(6);
            $user->phone_confirmation_code = md5($pin); //pin di hash dengan md5
            $user->phone_confirmation_expired_at = Carbon::now()->addMinutes((int) config('access.users.confirm_phone_time'));
            $user->notify(new UserNeedsSmsConfirmation($pin, $user->phone, $user->phone_confirmation_expired_at));
            $user->save();

            // uncomment for SMS sending
            // $user->notify(new UserNeedsSmsConfirmation($user->phone_confirmation_code));
            return jsonResponse(620, trans('auth.confirmation.resent_sms'), null, 200);
        }
        // no user found
        return jsonResponse(644, trans('auth.user_not_found'), null, 200);
    }
}
