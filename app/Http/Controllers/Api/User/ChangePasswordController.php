<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Controller;
use App\Notifications\Api\Auth\UserSendNewPinResetToken;
use App\Repositories\Api\Auth\UserRepository;
use App\Rules\Auth\UnusedPassword;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use LangleyFoxall\LaravelNISTPasswordRules\PasswordRules;
use Validator;

/**
 * Class ChangePasswordController.
 */
class ChangePasswordController extends Controller
{
    /**
     * @var UserRepository
     */
    protected $user;

    protected $exp_time;

    /**
     * ChangePasswordController constructor.
     *
     * @param UserRepository $user
     */
    public function __construct(UserRepository $user)
    {
        $this->user = $user;
    }

    /**
     * @param Request $request
     *
     * @return mixed
     */
    public function changePassword(Request $request)
    {
        $this->user = $request->user();

        if (! $this->user->canChangePassword()) {
            return jsonResponse(642, trans('auth.password.cannot_change'), null, 200);
        }

        $rules = [
            'old_password' => 'required',
            'password' => 'required|min:6|confirmed',
        ];

        $validation = Validator::make($request->all(), $rules);

        if ($validation->fails()) {
            $errors = $validation->errors();

            return jsonResponse(642, trans('api.http_code.642'), $errors, 200);
        }

        if (Hash::check($request->get('old_password'), $this->user->password)) {
            if (config('access.users.password_nist') == true) {
                $password_rules = PasswordRules::changePassword(
                    $this->user->email,
                    config('access.users.password_history') ? 'old_password' : null
                );
            } else {
                $password_rules = ['required', 'string', 'min:8', 'max:50'];
            }

            $rules = [
                'old_password' => 'required',
                'password' => array_merge(
                    [
                        new UnusedPassword($this->user),
                    ],
                    $password_rules,
                    ['confirmed']
                ),
            ];

            $validation = Validator::make($request->all(), $rules);

            if ($validation->fails()) {
                $errors = $validation->errors();

                return jsonResponse(642, trans('api.http_code.642'), $errors, 200);
            }

            $this->user->password = Hash::make($request->get('password'));
            $this->user->password_changed_at = now()->toDateTimeString();

            try {
                $this->user->save();

                return jsonResponse(620, trans('auth.user.password_updated'), null, 200);
            } catch (\Exception $e) {
                return jsonResponse(642, $e->getMessage(), null, 200);
            }
        } else {
            return jsonResponse(642, trans('auth.password.change_mismatch'), null, 200);
        }
    }

    /**
     * @param Request $request
     *
     * @return mixed
     */
    public function changePin(Request $request)
    {
        $rules = [
            'old_pin' => 'required',
            'pin' => 'required|min:4|confirmed',
        ];

        $validation = Validator::make($request->all(), $rules);

        if ($validation->fails()) {
            $errors = $validation->errors();

            return jsonResponse(642, trans('api.http_code.642'), $errors, 200);
        }

        $this->user = $request->user();

        if (Hash::check($request->get('old_pin'), $this->user->pin)) {
            $this->user->pin = Hash::make($request->get('pin'));

            try {
                $this->user->save();

                return jsonResponse(620, trans('auth.pin.pin_updated'), null, 200);
            } catch (\Exception $e) {
                return jsonResponse(642, $e->getMessage(), null, 200);
            }
        } else {
            return jsonResponse(642, trans('auth.pin.change_mismatch'), null, 200);
        }
    }

    /**
     * @param int $length
     *
     * @return string
     */
    public function generatePin($length = 6)
    {
        $characters = '1234567890';
        $characters_length = strlen($characters);
        $random_string = '';
        for ($i = 0; $i < $length; $i++) {
            $random_string .= $characters[rand(0, $characters_length - 1)];
        }

        return $random_string;
    }

    /**
     * @param Request $request
     *
     * TODO: * sementara tidak menggunakan validasi. jangan lupa dirubah
     *
     * jika user meminta PIN baru, maka akan dibuat kode reset kemudian dikirimkan email
     * setelah user menerima kode reset, baru membuat pin baru, jadi tidak langsung diganti
     *
     * @return mixed
     */
    public function pinResetCode(Request $request)
    {
        $this->user = $request->user();
        $now = Carbon::now();
        $this->exp_time = Carbon::now()->addMinutes((int) config('access.users.confirm_phone_time'));

        if ($this->user->phone_confirmed == 1) {
            if ($now <= $this->user->phone_confirmation_expired_at) {
                //woles
                return jsonResponse(644, trans('auth.confirmation.woles_please', ['time' => $this->user->phone_confirmation_expired_at->format('H:i')]), null, 200);
            }
            //proses
            try {
                $this->pin_tmp = $this->generatePin(6);
                $this->user->phone_confirmation_code = md5($this->pin_tmp);
                $this->user->phone_confirmation_expired_at = $this->exp_time;
                $this->user->save();
                $this->user->notify(new UserSendNewPinResetToken($this->user, $this->pin_tmp));

                return jsonResponse(620, trans('auth.confirmation.reset_pin_code_sent', ['time' => $this->exp_time->format('H:i')]), null, 200);
            } catch (\Exception $e) {
                return jsonResponse(642, $e->getMessage(), null, 200);
            }
        } else {
            //telepon belum dikonfirmasi
            return jsonResponse(642, trans('auth.confirmation.phone_not_confirmed'), null, 200);
        }

        return jsonResponse(642, trans('auth.confirmation.reset_pin_code_error'), null, 200);
    }

    /**
     * @param Request $request
     *
     * reset pin baru berdasarkan kode reset
     *
     * @return mixed
     */
    public function resetPin(Request $request)
    {
        $rules = [
            'code' => 'required|string|max:10',
            'new_pin' => 'required|string|max:10|confirmed',
        ];

        $messages = [
            //
        ];

        $validation = Validator::make($request->all(), $rules, $messages);

        if ($validation->fails()) {
            $errors = $validation->errors();

            return jsonResponse(642, trans('api.http_code.642'), $errors, 200);
        }

        $this->user = $request->user();
        //cek expiration
        $now = Carbon::now();

        // dd(md5($request->get('code')) .' '. $request->get('code') . ' ' . $this->user->phone_confirmation_code);

        if (($this->user->phone_confirmation_code != null) && ($this->user->phone_confirmation_expired_at != null)) {
            if ($now <= $this->user->phone_confirmation_expired_at) {
                //ok, masih di dalam waktu proses
                if (md5($request->get('code')) == $this->user->phone_confirmation_code) {
                    $this->user->pin = Hash::make($request->get('new_pin'));
                    $this->user->phone_confirmation_code = null;
                    $this->user->phone_confirmation_expired_at = null;

                    $this->user->save();

                    return jsonResponse(620, trans('auth.confirmation.reset_pin_success'), null, 200);
                }

                return jsonResponse(642, trans('auth.confirmation.reset_pin_code_error'), null, 200);
            }
            //expired
            return jsonResponse(644, trans('auth.confirmation.pin_time_expired', ['time' => $this->user->phone_confirmation_expired_at->format('H:i')]), null, 200);
        }

        return jsonResponse(644, trans('auth.unknown'), null, 200);
    }
}
