<?php

namespace App\Http\Requests\Backend\Master\Customer;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCustomerRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return $this->user()->can('edit customer');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'cust_code' => ['required', 'string', 'max:20', Rule::unique('customers')->ignore($this->route('customer')->cust_code, 'cust_code')],
            'cust_name' => 'required',
            'email' => ['required','email', Rule::unique('customers')->ignore($this->route('customer')->email, 'email')],
            'contact' => ['required', Rule::unique('customers')->ignore($this->route('customer')->contact, 'contact')],
            'address' => 'required',
            'province' => 'nullable',
            'city' => 'nullable',
            'kecamatan' => 'nullable',
            'kelurahan' => 'nullable',
            'kode_pos' => 'nullable',
            'longitude' => 'nullable',
            'latitude' => 'nullable',
            'description' => 'nullable',
            'reff_code' => 'nullable',
            'foto' => 'nullable',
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
            'cust_code.required' => trans('customer.validation.cust_code_required'),
            'cust_code.unique' => trans('customer.validation.cust_code_unique'),
            'cust_name.required' => trans('customer.validation.cust_name_required'),
            'cust_name.unique' => trans('customer.validation.cust_name_unique'),
            'address.required' => trans('customer.validation.address_required'),
            'contact.required' => trans('customer.validation.contact_required'),
            'contact.unique' => trans('customer.validation.contact_unique'),
            'email.required' => trans('customer.validation.email_required'),
            'email.unique' => trans('customer.validation.email_unique'),
        ];
    }
}
