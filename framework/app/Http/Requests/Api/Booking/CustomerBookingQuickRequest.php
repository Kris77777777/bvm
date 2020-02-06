<?php

namespace App\Http\Requests\Api\Booking;

use App\Http\Requests\Api\DefaultFormRequest;

class CustomerBookingQuickRequest extends DefaultFormRequest
{
    public function rules()
    {
        return [
            'customer_location_id' => 'required',
            'booking.*.amount' => 'required',
            'booking' => 'required',
            'expected_date' => 'required',
            'expected_time' => 'required'
        ];
    }
}
