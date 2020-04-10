<?php

namespace App\Http\Requests\Api\Driver\Auth;

use App\Http\Requests\Api\DefaultFormRequest;

class DriverGenerateForgetCodeRequest extends DefaultFormRequest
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
        ];
    }
}
