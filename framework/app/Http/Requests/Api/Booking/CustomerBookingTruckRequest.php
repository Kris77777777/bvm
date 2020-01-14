<?php

namespace App\Http\Requests\Api\Booking;

use App\Http\Requests\Api\DefaultFormRequest;

class CustomerBookingTruckRequest extends DefaultFormRequest
{
    public function rules()
    {
        return [
            'customer_location_id' => 'required',
            'driver_id' => 'required',
            'booking.*.compartment_id' => 'required',
            'booking.*.product_id' => 'required',
            'booking' => 'required|array',
            'expected_date' => 'required',
            'expected_time' => 'required'
        ];
    }
}
