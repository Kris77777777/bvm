<?php

namespace App\Http\Requests\Driver;

use Illuminate\Foundation\Http\FormRequest;

class StoreDriverRequest extends FormRequest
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
            'first_name' => 'required',
            'last_name' => 'required',
            'vehicle_id' => 'nullable|unique:drivers,vehicle_id,'.$this->id.',id,deleted_at,NULL',
            'phone_number' => 'required|unique:drivers,phone_number,'.$this->id.',id,deleted_at,NULL',
            'license_number' => 'required',
            'license_type' => 'required',
            'license_issue_date' => 'required',
            'license_expiry_date' => 'required',
            'status' => 'required'
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     *
     * @return array
     */
    public function messages()
    {
        return [
            'vehicle_id.unique' => 'The Vehicle has already been taken.',
            'phone_number.unique' => 'The Phone number has already been taken.',
        ];
    }
}
