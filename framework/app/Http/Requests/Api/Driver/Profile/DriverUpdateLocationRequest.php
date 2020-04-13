<?php

namespace App\Http\Requests\Api\Driver\Profile;

use App\Http\Requests\Api\DefaultFormRequest;

class DriverUpdateLocationRequest extends DefaultFormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'latitude' => 'required',
            'longitude' => 'required'
        ];
    }
}
