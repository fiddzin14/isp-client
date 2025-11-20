<?php

namespace App\Http\Requests\Backend\Master\Category;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCategoryRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return $this->user()->can('update category');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'category_id' => ['required', 'string', 'max:20', Rule::unique('categories')->ignore($this->route('category')->category_id, 'category_id')],
            'category_name' => 'required',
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
            'category_id.required' => trans('category.validation.category_id_required'),
            'category_id.unique' => trans('category.validation.category_id_unique'),
            'category_name.required' => trans('category.validation.category_name_required'),
            'category_name.unique' => trans('category.validation.category_name_unique'),
        ];
    }
}
