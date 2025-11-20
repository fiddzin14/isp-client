<?php

namespace App\Http\Requests\Backend\Auth\User;

use App\Rules\Auth\UnusedPassword;
use Illuminate\Foundation\Http\FormRequest;
use LangleyFoxall\LaravelNISTPasswordRules\PasswordRules;

/**
 * Class UpdateUserPasswordRequest.
 */
class UpdateUserPasswordRequest extends FormRequest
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
        if (config('access.users.password_nist') == true) {
            $password_rules = PasswordRules::register($this->email);
        } else {
            $password_rules = ['required', 'string', 'min:8', 'max:50', 'confirmed'];
        }

        return [
            'password' => array_merge(
                [
                    // new UnusedPassword((int) $this->segment(4)), //id
                    new UnusedPassword($this->segment(4)),  //uuid
                ],
                $password_rules
            ),
        ];
    }
}
