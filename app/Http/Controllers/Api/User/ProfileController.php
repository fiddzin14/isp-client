<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\User\UpdateProfileRequest;
use App\Repositories\Api\Auth\UserRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Intervention\Image\ImageManagerStatic as Image;
use Validator;

/**
 * Class ProfileController.
 */
class ProfileController extends Controller
{
    /**
     * @var UserRepository
     */
    protected $user;

    /**
     * ProfileController constructor.
     *
     * @param UserRepository $user
     */
    public function __construct(UserRepository $user)
    {
        $this->user = $user;
    }

    /**
     * @param Illuminate\Http\Request $request
     *
     * @return json
     */
    public function detail(Request $request)
    {
        $user = $request->user();
        $data = $user->only([
            'first_name',
            'last_name',
            'full_name',
            'username',
            'phone',
            'email',
            'picture',
            'uuid', ]);
        $data['user_roles'] = $user->role_list;

        return jsonResponse(620, trans('api.http_code.620'), $data, 200);
    }

    /**
     * @param UpdateProfileRequest $request
     *
     * @return mixed
     */
    public function update(Request $request)
    {
        $rules = [
            'first_name' => 'required|string|max:50',
            'last_name' => 'required|string|max:50',
        ];

        if (config('access.users.change_email') && $request->has('email')) {
            $rules = Arr::add($rules, 'email', ['required', 'string', 'email', 'max:191', Rule::unique('users')->where(function ($query) use ($request) {
                return $query->where('email', '<>', $request->user()->email);
            }),
            ]);
        } else {
            $request->merge(['email' => null]);
        }

        if (config('access.users.change_username') && $request->has('username')) {
            $rules = Arr::add($rules, 'username', ['required', 'alpha_num', 'min:6', 'max:50',
                Rule::unique('users')->where(function ($query) use ($request) {
                    return $query->where('username', '<>', $request->user()->username);
                }), ]);
        } else {
            $request->merge(['username' => null]);
        }

        if (config('access.users.change_phone') && $request->has('phone')) {
            $rules = Arr::add($rules, 'phone', ['required', 'string', 'min:8', 'max:14',
                Rule::unique('users')->where(function ($query) {
                    return $query->where('phone', '<>', request()->user()->phone);
                }), 'regex:/\+(62)8[0-9]{8,12}$/u', ]);
        } else {
            $request->merge(['phone' => null]);
        }

        $messages = [
            //
        ];

        $validation = Validator::make($request->all(), $rules, $messages);

        if ($validation->fails()) {
            $errors = $validation->errors();

            return jsonResponse(642, trans('api.http_code.642'), $errors, 200);
        }

        $user = $request->user();
        $output = false;

        try {
            $output = $this->user->updateProfile($user->id, $request->only('first_name', 'last_name', 'email', 'username', 'phone'));
        } catch (\Exception $e) {
            return jsonResponse(642, $e->getMessage(), null, 200);
        }

        $flash = trans('auth.user.profile_updated');

        $revoke_token = false;

        if (is_array($output)) {
            if ($output['email_changed'] == true) {
                if (config('access.users.confirm_email') == true) {
                    $flash .= trans('auth.user.email_changed_need_confirm_notice');
                    $revoke_token = true;
                } else {
                    $flash .= trans('auth.user.email_changed_notice');
                }
            }

            if ($output['username_changed'] == true) {
                $flash .= trans('auth.user.username_changed_notice');
            }

            if ($output['phone_changed'] == true) {
                if (config('access.users.confirm_phone') == true) {
                    $flash .= trans('auth.user.phone_changed_need_confirm_notice');
                    $revoke_token = true;
                } else {
                    $flash .= trans('auth.user.phone_changed_notice');
                }
            }

            if ($revoke_token) {
                $user = $request->user();
                $token = $user->token();

                try {
                    if (config('access.single_login')) {
                        //revoke from all devices
                        DB::table('oauth_access_tokens')
                            ->where('user_id', $user->id)
                            ->update([
                                'revoked' => true,
                            ]);
                    } else {
                        //just this token
                        $token->revoke();
                    }
                } catch (\Exception $e) {
                    //failed to revoke user
                    \Log::debug('tidak dapat me-revoke token');
                }
                // }
            }

            if ($output['success'] == true) {
                if (($output['email_changed'] == true) || ($output['username_changed'] == true) || ($output['phone_changed'] == true)) {
                    //user needs relogin. please be aware of this in frontend section
                    return jsonResponse(621, $flash, null, 200);
                }
                //normal response
                return jsonResponse(620, $flash, null, 200);
            }

            return jsonResponse(642, trans('auth.unknown'), null, 200);
        }
    }

    /**
     * @param UpdateProfileRequest $request
     *
     * @return mixed
     */
    public function updatePicture(Request $request)
    {
        $rules = [
            'avatar' => 'required',
        ];

        $messages = [
            //
        ];

        $validation = Validator::make($request->all(), $rules, $messages);

        if ($validation->fails()) {
            $errors = $validation->errors();

            return jsonResponse(642, trans('api.http_code.642'), $errors, 200);
        }

        $input_avatar = $request->get('avatar');

        $user = $request->user();

        //check mime type
        if (substr($input_avatar, 0, 11) == 'data:image/') {
            $avatar = Image::make($input_avatar)->resize(240, 240)->encode('png', 100);
            $avatar->save('storage/avatars/'.$user->uuid.'.png');
            $user->avatar_type = 'storage';
            $user->avatar_location = 'avatars/'.$user->uuid.'.png';
        }

        $output = false;

        try {
            $user->save();
            $output = true;
        } catch (\Exception $e) {
            $output = false;
            \Log::debug('ProfileController tidak bisa save'.$e->getMessage());

            return jsonResponse(642, $e->getMessage(), null, 200);
        }

        if ($output == true) {
            return jsonResponse(620, trans('auth.user.profile_updated'), null, 200);
        }

        return jsonResponse(642, trans('auth.unknown'), null, 200);
    }
}
