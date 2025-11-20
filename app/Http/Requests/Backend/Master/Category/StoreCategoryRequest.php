<?php

namespace App\Http\Requests\Backend\Master\Category;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCategoryRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return $this->user()->can('store category');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'category_id' => ['required', Rule::unique('categories')],
            'category_name' => ['required', Rule::unique('categories')],
        ];
    }

    /**
     * Get the validation message that apply to the request.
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
