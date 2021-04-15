<?php

namespace App\Http\Requests\Location;

use Illuminate\Foundation\Http\FormRequest;

class StoreLocationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'province_id' => 'required',
            'district_id' => 'required',
            'commune_id' => 'required',
            'province_code' => 'required',
            'district_code' => 'required',
            'commune_code' => 'required',
            'division_code' => 'required',
        ];
    }
}
