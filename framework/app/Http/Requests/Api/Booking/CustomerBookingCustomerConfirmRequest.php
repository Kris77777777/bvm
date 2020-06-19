<?php

namespace App\Http\Requests\Api\Booking;

use App\Http\Requests\Api\DefaultFormRequest;

class CustomerBookingCustomerConfirmRequest extends DefaultFormRequest
{
    public function rules()
    {
        return [
            'expected_delivery_at' => 'required|date',
            'expected_arrive_at' => 'nullable|date',
            'orders.*.location_id' => 'required',
            'orders.*.product_id' => 'required',
            'orders.*.vehicle_id' => 'required',
            'orders.*.compartment_id' => 'required'
        ];
    }
}
