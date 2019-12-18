<?php

namespace App\Http\Requests\Api\Auth;

use App\Http\Requests\Api\DefaultFormRequest;

class AuthGetAuthorizeCodeRequest extends DefaultFormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'device_os' => 'required|max:255',
        ];
    }
}
