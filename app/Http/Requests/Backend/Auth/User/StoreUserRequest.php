<?php

namespace App\Http\Requests\Backend\Auth\User;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use LangleyFoxall\LaravelNISTPasswordRules\PasswordRules;

/**
 * Class StoreUserRequest.
 */
class StoreUserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return $this->user()->isAdmin();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        if (config('access.users.password_nist') == true) {
            $password_rules = PasswordRules::register(request()->get('email'));
        } else {
            $password_rules = ['required', 'string'];
        }

        return [
            'first_name' => ['required'],
            'last_name' => ['required'],
            'email' => ['required', 'email', Rule::unique('users')],
            'username' => ['required', 'alpha_num', 'min:4', 'max:50',
                Rule::unique('users')->where(function ($query) {
                    return $query->where('email', '<>', request()->get('email'));
                }), ],
            'phone' => ['required', 'min:8', 'max:18',
                Rule::unique('users')->where(function ($query) {
                    return $query->where('email', '<>', request()->get('email'))->where('username', '<>', request()->get('username'));
                }), 'regex:/\+(62)8[0-9]{8,12}$/u', ],
            'password' => array_merge(
                $password_rules,
                ['min:8', 'max:50', 'confirmed']
            ),
            'roles' => ['required', 'array'],
        ];
    }
}
