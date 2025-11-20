<?php

namespace App\Http\Requests\Frontend\User;

use App\Helpers\Auth\SocialiteHelper;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Arr;
use Illuminate\Validation\Rule;

/**
 * Class UpdateProfileRequest.
 */
class UpdateProfileRequest extends FormRequest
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
        $rules = [
            'first_name' => ['required'],
            'last_name' => ['required'],
            'email' => ['sometimes', 'required', 'email'],
            'avatar_type' => ['required', Rule::in(array_merge(['none', 'gravatar', 'storage'], (new SocialiteHelper)->getAcceptedProviders()))],
            'avatar_location' => ['sometimes', 'image'],
        ];

        if (config('access.users.change_username')) {
            $rules = Arr::add($rules, 'username', ['required', 'alpha_num', 'min:5', 'max:50']);
        }
        
        if (config('access.users.change_phone')) {
            $rules = Arr::add($rules, 'phone', ['required', 'min:8', 'max:18', 'regex:/\+(62)8[0-9]{8,12}$/u']);
        }

        return $rules;
    }
}
