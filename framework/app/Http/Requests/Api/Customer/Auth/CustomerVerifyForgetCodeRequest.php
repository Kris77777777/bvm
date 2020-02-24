<?php

namespace App\Http\Requests\Api\Customer\Auth;

use App\Http\Requests\Api\DefaultFormRequest;

class CustomerVerifyForgetCodeRequest extends DefaultFormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'email' => 'required|email|max:255',
            'code' => 'required',
        ];
    }
}
