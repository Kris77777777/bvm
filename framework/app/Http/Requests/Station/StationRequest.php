<?php

namespace App\Http\Requests\Station;
use Auth;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class StationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        // if (Auth::user()->user_type == "S" || Auth::user()->user_type == "O") {
        //     return true;
        // } else {
        //     abort(404);
        // }
        return true;
    }

    /**
     * Returns validations errors.
     *
     * @param Validator $validator
     * @throws  HttpResponseException
     */
    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json(['success' => false, 'message' => $validator->errors()], 412));
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'location_code' => 'required|unique:stations,location_code,'.$this->id.',id,deleted_at,NULL',
            'name' => 'required',
            'distance' => 'required',
            'customer_id' => 'required',
            'station_contact_number' => 'required',
            'station_type_id' => 'required',
            'mission_allowance' => 'required',
            'storages' => 'array',
            'storages.*.product_id' => 'required',
            'storages.*.storage_type' => 'required',
            'province_id' => 'required',
            'province_code' => 'required',
            'district_id' => 'required',
            'district_code' => 'required',
            'commune_id' => 'required',
            'commune_code' => 'required',
            'village_id' => 'required',
            'village_code' => 'required',
        ];
    }
}
