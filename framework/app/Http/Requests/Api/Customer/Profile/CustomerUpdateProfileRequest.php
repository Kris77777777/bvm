<?php

namespace App\Http\Requests\Api\Customer\Profile;

use App\Http\Requests\Api\DefaultFormRequest;

class CustomerUpdateProfileRequest extends DefaultFormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name' => 'required',
            'email' => 'required',
            'phone_number' => 'required',
        ];
    }
}
