<?php

namespace App\Http\Requests;


use App\Http\Requests\Api\DefaultFormRequest;

class DeliveryStoreRequest extends DefaultFormRequest
{
	public function rules() {
		return [
			'vehicle_id' => 'required',
            'selected_orders' => 'required|array',
            'delivery_date' => 'required',
            'expected_date' => 'required',
            'seal_number' => 'required',
            'warehouse_export_card' => 'required',
            'customs_card' => 'required',
            'expected_completed_delivery_date' => 'required'
		];
	}

	public function messages()
    {
        return [
            'selected_order.required' => 'Orders filed is required',
            'selected_order.array' => 'Orders filed is required',
        ];
    }
}
