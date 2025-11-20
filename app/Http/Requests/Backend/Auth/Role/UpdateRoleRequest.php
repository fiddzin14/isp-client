<?php

namespace App\Http\Requests\Backend\Auth\Role;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Class UpdateRoleRequest.
 */
class UpdateRoleRequest extends FormRequest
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
        if (config('access.roles.role_must_contain_permission') == true) {
            return [
                'name' => ['required'],
                'permissions' => ['required'],
            ];
        }

        return [
            'name' => ['required'],
        ];
    }

    /**
     * Get the validation messages that apply to the request.
     *
     * @return array
     */
    public function messages()
    {
        return [
            'name.required' => trans('validation.messages.backend.auth.roles.name.required'),
            'name.unique' => trans('validation.messages.backend.auth.roles.name.unique'),
            'permissions.required' => trans('validation.messages.backend.auth.roles.permissions.required'),
        ];
    }
}
