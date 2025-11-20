<?php

namespace App\Http\Requests\Frontend\Auth;

use Arcanedev\NoCaptcha\Rules\CaptchaRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use LangleyFoxall\LaravelNISTPasswordRules\PasswordRules;

/**
 * Class RegisterRequest.
 */
class RegisterRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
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
            $password_rules = ['required', 'string', 'min:8', 'max:50', 'confirmed'];
        }

        return [
            'name' => [
                'required',
                'regex:/^([a-zA-Z]{3,}\s[a-zA-z]{1,}\'?-?[a-zA-Z]{2,}\s?([a-zA-Z]{1,})?)/u',
            ],
            'email' => ['required', 'string', 'email', Rule::unique('users')],
            'phone' => ['required', 'min:8', 'max:18',
                Rule::unique('users')->where(function ($query) {
                    return $query->where('email', '<>', request()->get('email'))->where('username', '<>', request()->get('username'));
                }), 'regex:/08[0-9]{6,10}$/u', ],
            'password' => $password_rules,
            'g-recaptcha-response' => array_merge(
                [
                    Rule::requiredIf(config('main.captcha_status.register_form')),
                ],
                [
                    new CaptchaRule,
                ]
            ),
        ];
    }

    /**
     * @return array
     */
    public function messages()
    {
        return [
            'g-recaptcha-response.required_if' => __('validation.required', ['attribute' => 'captcha']),
        ];
    }
}
