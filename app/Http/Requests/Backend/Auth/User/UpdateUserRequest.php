<?php

namespace App\Http\Requests\Backend\Auth\User;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Class UpdateUserRequest.
 */
class UpdateUserRequest extends FormRequest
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
        return [
            'first_name' => ['required'],
            'last_name' => ['required'],
            'roles' => ['required', 'array'],
            'email' => ['required', 'email', 'max:191', Rule::unique('users')->ignore($this->route('user')->uuid, 'uuid')],
            'username' => ['required', 'alpha_num', 'min:4', 'max:50',
                Rule::unique('users')->where(function ($query) {
                    return $query->where('email', '<>', request()->get('email'));
                })->ignore($this->route('user')->uuid, 'uuid'), ],
            'phone' => ['required', 'min:8', 'max:18',
                Rule::unique('users')->where(function ($query) {
                    return $query->where('email', '<>', request()->get('email'))->where('username', '<>', request()->get('username'));
                })->ignore($this->route('user')->uuid, 'uuid'), 'regex:/\+(62)8[0-9]{8,12}$/u', ],
        ];
    }
}
