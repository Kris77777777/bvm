<?php

namespace App\Http\Requests;


use App\Http\Requests\Api\DefaultFormRequest;

class PrepareDeliveryStoreRequest extends DefaultFormRequest
{
	public function rules() {
		return [
			'vehicle_id' => 'required',
            'selected_booking_compartments' => 'required|array',
            'delivery_date' => 'required',
            'expected_date' => 'required'
		];
	}

	public function messages()
    {
        return [
            'selected_booking_compartment.required' => 'Orders filed is required',
            'selected_booking_compartment.array' => 'Orders filed is required',
        ];
    }
}
