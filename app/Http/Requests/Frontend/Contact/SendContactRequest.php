<?php

namespace App\Http\Requests\Frontend\Contact;

use Arcanedev\NoCaptcha\Rules\CaptchaRule;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Class SendContactRequest.
 */
class SendContactRequest extends FormRequest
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
     * Validate contact request.
     *
     * @param  \Illuminate\Http\Request  $request
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function rules()
    {
        if (request()->user() != null) {
            return [
                'subject' => 'required|string|min:6',
                'message' => 'required|string|min:10|max:400',
            ];
        }

        if (config('main.captcha_status.contact_form')) {
            return [
                'name' => 'required|string|min:6',
                'email' => 'required|email',
                'phone' => 'required|regex:/(\+)?[0-9-]{8,16}$/u', //+62xxx atau 08xxx match
                'subject' => 'required|string|min:6',
                'message' => 'required|string|min:10|max:400',
                'g-recaptcha-response' => ['required', new CaptchaRule],
            ];
        }

        return [
            'name' => 'required|string|min:6',
            'email' => 'required|email',
            'phone' => 'required|regex:/(\+)?[0-9-]{8,16}$/u', //+62xxx atau 08xxx match
            'subject' => 'required|string|min:6',
            'message' => 'required|string|min:10|max:400',
        ];
    }

    // @return array
    public function messages()
    {
        return [
            'g-recaptcha-response.required_if' => __('validation.required', ['attribute' => 'captcha']),
        ];
    }
}
