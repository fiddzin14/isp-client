<?php

namespace App\Http\Requests\Backend\Master\Outlet;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreOutletRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return $this->user()->can('create outlet');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'outlet_code' => ['required', Rule::unique('outlets')],
            'outlet_name' => ['required', Rule::unique('outlets')],
            'pic' => 'required',
            'no_telp' => 'required',
            'email' => ['nullable','email', Rule::unique('outlets')],
            'address' => 'required',
            'province' => 'nullable',
            'city' => 'nullable',
            'kecamatan' => 'nullable',
            'kelurahan' => 'nullable',
            'kode_pos' => 'nullable',
            'longitude' => 'nullable',
            'latitude' => 'nullable',
            'description' => 'nullable',
            'pic_contact' => 'required',
            'manager' => 'nullable',
            'outlet_type' => 'required',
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
            'outlet_code.required' => trans('outlet.validation.outlet_code_required'),
            'outlet_code.unique' => trans('outlet.validation.outlet_code_unique'),
            'outlet_name.required' => trans('outlet.validation.outlet_name_required'),
            'outlet_name.unique' => trans('outlet.validation.outlet_name_unique'),
            'address.required' => trans('outlet.validation.address_required'),
            'pic.required' => trans('outlet.validation.pic_required'),
            'pic_contact.required' => trans('outlet.validation.pic_contact_required'),
            'no_telp.required' => trans('outlet.validation.no_telp_required'),
            'email.unique' => trans('outlet.validation.email_unique'),
            'outlet_type.required' => trans('outlet.validation.outlet_type_required'),
        ];
    }
}
