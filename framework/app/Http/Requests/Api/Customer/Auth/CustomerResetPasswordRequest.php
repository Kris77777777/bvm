<?php

namespace App\Http\Requests\Api\Customer\Auth;

use App\Http\Requests\Api\DefaultFormRequest;

class CustomerResetPasswordRequest extends DefaultFormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'token' => 'required',
            'email' => 'required',
            'password' => 'required|min:8',
            'confirm_password' => 'required|same:password',
        ];
    }
}
