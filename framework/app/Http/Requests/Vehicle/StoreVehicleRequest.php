<?php

namespace App\Http\Requests\Vehicle;

use Illuminate\Foundation\Http\FormRequest;

class StoreVehicleRequest extends FormRequest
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
        $rules = [
            'vehicle_type' => 'required',
            'model' => 'required',
            'brand' => 'required',
            'vehicle_made_year' => 'required',
            'vehicle_registration_id' => 'required',
            'frame_number' => 'required',
            'engine_number' => 'required',
            'vehicle_weight' => 'required',
            'gross_weight' => 'required',
            'inspection_date' => 'required',
            'inspection_expiry_date' => 'required',
            'plate_number' => 'required',
            'maximum_delivery_distance' => 'required',
            'transportation_date' => 'required',
            'transportation_expiry_date' => 'required',
            'road_tax_payment_date' => 'required',
            'fuel_transport_vehicle_id' => 'required',
            'fuel_vehicle_transport_issue_date' => 'required',
            'pump_built_in' => 'required',
            'service_status' => 'required'
        ];

        if($this->vehicle_type == 'tanker_truck') {
            $rules['fuel_consumption_rate'] = 'required';
            $rules['mileage'] = 'required';
            $rules['insurance_policy_issue_date'] = 'required';
            $rules['schedule_inspection_interval'] = 'required';
            $rules['next_schedule_inspection_mile'] = 'required';
        }

        if($this->vehicle_type == 'prime_mover') {
            $rules['semitrailer_model'] = 'required';
            $rules['semitrailer_brand'] = 'required';
            $rules['semitrailer_plate_number'] = 'required';
            $rules['semitrailer_made_year'] = 'required';
            $rules['semitrailer_calibration_date'] = 'required';
            $rules['semitrailer_vin'] = 'required';
        }

        return $rules;
    }
}
