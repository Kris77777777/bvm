<?php

namespace App\Http\Requests\Api\Driver\Auth;

use App\Http\Requests\Api\DefaultFormRequest;

class DriverLoginRequest extends DefaultFormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'phone_number' => 'required',
            'password' => 'required',
        ];
    }
}
