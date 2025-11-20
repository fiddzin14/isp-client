<?php

namespace App\Http\Requests\Backend\Main\Setting;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Class EditSettingRequest.
 */
class EditSettingRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return $this->user()->canany(['manage setting', 'edit setting']);
        // return auth()->hasPermissions(['manage-setting','edit-setting','edit-own-setting'],false);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            //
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
            //
        ];
    }
}
