<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\Api\Booking\CustomerBookingQuickRequest;
use App\Http\Requests\Api\Booking\CustomerBookingTruckRequest;
use App\Http\Resources\Booking\BookingListByStatusCustomerResource;
use App\Http\Resources\Booking\BookingListCustomerResource;
use App\Http\Resources\Booking\BookingShowCustomerResource;
use App\Model\Booking;
use DB;
use Exception;

class BookingController extends ApiController
{
    public function listCustomer()
    {
        try {
            $this->getParams();
            $this->params['status'] = request('status');

            return $this->ok(BookingListByStatusCustomerResource::collection(Booking::listCustomer($this->params)));
        } catch (Exception $e) {
            report($e);
            return $this->fail($e->getMessage(), 500);
        }
    }

    public function listHistoryCustomer()
    {
        try {
            $this->getParams();
            $this->params['status'] = request('status');

            return $this->ok(BookingListCustomerResource::collection(Booking::listHistoryCustomer($this->params)));
        } catch (Exception $e) {
            report($e);
            return $this->fail($e->getMessage(), 500);
        }
    }

    public function listDriver()
    {
        try {
            $this->getParams();

            return $this->ok(BookingListCustomerResource::collection(Booking::listDriver($this->params)));
        } catch (Exception $e) {
            report($e);
            return $this->fail($e->getMessage(), 500);
        }
    }

    public function showCustomer($id)
    {
        try {
            $booking = Booking::with('compartments', 'products', 'quick_booking_products')->ownerCustomer()->find($id);

            if(!$booking) {
                return $this->fail('Booking not found.');
            }

            return $this->ok(new BookingShowCustomerResource($booking));
        } catch (Exception $e) {
            report($e);
            return $this->fail($e->getMessage(), 500);
        }
    }

    public function showDriver($id)
    {
        try {
            $booking = Booking::with('compartments', 'products', 'quick_booking_products')->ownerDriver()->find($id);

            if(!$booking) {
                return $this->fail('Booking not found.');
            }

            return $this->ok(new BookingShowCustomerResource($booking));
        } catch (Exception $e) {
            report($e);
            return $this->fail($e->getMessage(), 500);
        }
    }

    public function customerBookingTruck(CustomerBookingTruckRequest $request)
    {
        try {
            DB::BeginTransaction();
            $booking = Booking::customerBookingTruck($request);

            if(isset($booking['error_message'])) {
                return $this->fail($booking['error_message']);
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

    public function customerBookingQuick(CustomerBookingQuickRequest $request)
    {
        try {
            DB::BeginTransaction();
            $booking = Booking::customerBookingQuick($request);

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

    public function customerCancel()
    {
        try {
            DB::BeginTransaction();
            $booking = Booking::customerCancel(request('booking_id'));

            if(isset($booking['error_message'])) {
                return $this->fail($booking['error_message']);
            }

            DB::commit();
            return $this->ok();
        } catch (Exception $e) {
            DB::rollback();
            report($e);
            return $this->fail($e->getMessage(), 500);
        }
    }
}
