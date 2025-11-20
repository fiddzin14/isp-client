<?php

namespace App\Http\Requests\Frontend\Auth;

// use App\Http\Requests\Request;
use Arcanedev\NoCaptcha\Rules\CaptchaRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Class RegisterRequest.
 */
class LoginRequest extends FormRequest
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
        return [
            'account' => ['required', 'string', 'max:191'],
            'password' => ['required', 'max:191'],
            'g-recaptcha-response' => array_merge(
                [
                    Rule::requiredIf(config('main.captcha_status.login_form')),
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
