<?php

namespace App\Http\Requests\Backend\Main\Setting;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Class UpdateSettingRequest.
 */
class UpdateSettingRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return $this->user()->canany(['manage setting', 'update setting']);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            // 'name' => 'required|string|min:3|max:50',
            // 'uuid' => ['required', 'string'],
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
            'name.required' => trans('settings.validation.name.required'),
            'name.string' => trans('settings.validation.name.string'),
            'name.min' => trans('settings.validation.name.min'),
            'name.max' => trans('settings.validation.name.max'),
            'uuid.required' => trans('settings.validation.uuid.required'),
            'uuid.string' => trans('settings.validation.uuid.string'),
            'uuid.unique' => trans('settings.validation.uuid.unique'),
        ];
    }
}
