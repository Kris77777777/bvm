<?php

namespace App\Http\Requests\Station;
use Auth;
use Illuminate\Foundation\Http\FormRequest;

class StationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        if (Auth::user()->user_type == "S" || Auth::user()->user_type == "O") {
            return true;
        } else {
            abort(404);
        }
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
            'location_id' => 'required',
            'distance' => 'required',
            'customer_id' => 'required',
            'station_contact_number' => 'required',
            'station_type_id' => 'required',
            'mission_allowance' => 'required',
            'storages' => 'array',
            'storages.*.product_id' => 'required',
            'storages.*.maximum_storage' => 'required',
            'storages.*.storage_type' => 'required',
        ];
    }
}
