<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\Api\Booking\CustomerBookingCustomerConfirmRequest;
use App\Http\Requests\Api\Booking\CustomerBookingQuickRequest;
use App\Http\Requests\Api\Booking\CustomerBookingTruckRequest;
use App\Http\Resources\Booking\BookingListByStatusCustomerResource;
use App\Http\Resources\Booking\BookingListCustomerResource;
use App\Http\Resources\Booking\BookingShowCustomerResource;
use App\Model\Booking;
use App\Model\Compartment;
use App\Model\Customer;
use App\Model\CustomerLocation;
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

    public function confirmCustomer(CustomerBookingCustomerConfirmRequest $request)
    {
        try {
            DB::BeginTransaction();
            $booking = Booking::create([
                'created_from_type' => Customer::class,
                'customer_id' => auth()->user()->id,
                'expected_at' => $request->expected_delivery_at,
                'note' => $request->note,
                'status' => 'pending'
            ]);

            $booking_compartments = [];

            foreach ($request->orders as $order)
            {
                if(!auth()->user()->customer_locations()->where('id', $order['location_id'])->first()) return $this->fail('Location not found');

                $compartment = Compartment::has('vehicle')->where('is_booked', 0)->where('id', $order['compartment_id'])->get();

                if(!count($compartment)) return $this->fail('Truck or compartment has been booked');

                Compartment::has('vehicle')->where('is_booked', 0)->where('id', $order['compartment_id'])->update(['is_booked' => 1]);

                $compartment = Compartment::with('vehicle.compartments.pending_bookings')->has('vehicle')->find($order['compartment_id']);

                if(!$compartment) return $this->fail('Truck or compartment has been booked');

                $direction_id = Compartment::getDirectionOfVehicle($compartment);

                $customer_location = CustomerLocation::find($order['location_id']);

                if(!$customer_location || ($direction_id && $customer_location->direction_id != $direction_id)) return $this->fail('Compartment: ' . $compartment->vehicle->license_plate . ' - ' . $compartment->name . ' has wrong direction.');

                $booking_compartments[$order['compartment_id']] = [
                    'product_id' => $order['product_id'],
                    'customer_location_id' => $order['location_id'],
                    'note' => $order['note']
                ];
            }

            $booking->compartments()->sync($booking_compartments);

            $booking->trackings()->create([
                'user_id' => auth()->user()->id,
                'user_type' => Customer::class,
                'message' => 'booking.created',
            ]);

            DB::commit();
            return $this->ok();
        } catch (Exception $e) {
            DB::rollback();
            report($e);
            return $this->fail($e->getMessage(), 500);
        }
    }
}
