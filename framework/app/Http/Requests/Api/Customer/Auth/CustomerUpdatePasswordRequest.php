<?php

namespace App\Http\Requests\Api\Customer\Auth;

use App\Http\Requests\Api\DefaultFormRequest;

class CustomerUpdatePasswordRequest extends DefaultFormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'old_password' => 'required',
            'password' => 'required|min:8',
            'confirm_password' => 'required|same:password',
        ];
    }
}
