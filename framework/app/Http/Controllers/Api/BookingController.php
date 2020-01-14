<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\Api\Booking\CustomerBookingTruckRequest;
use App\Model\Booking;
use DB;
use Exception;

class BookingController extends ApiController
{
    public function customerBookingTruck(CustomerBookingTruckRequest $request)
    {
        try {
            DB::BeginTransaction();
            $booking = Booking::customerBookingTruck($request);

            if(!$booking) {
                return $this->fail('Vehicle has already booked');
            }

            DB::commit();
            return $this->ok([
                'booking_id' => $booking->id
            ]);
        } catch (Exception $e) {
            DB::rollback();
            report($e);
            return $this->fail($e->getMessage(), 500);
        }
    }

    public function listCustomer()
    {

    }
}
