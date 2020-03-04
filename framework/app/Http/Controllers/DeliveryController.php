<?php

namespace App\Http\Controllers;


use App\Model\Booking;
use App\Http\Resources\Compartment\CompartmentListCustomerResource;

class DeliveryController extends Controller {
    public function listBookedTruck()
    {
        $booking=Booking::with('driver.driver_vehicle.vehicle')->first();
        $available_compartments =$booking->driver
            ->driver_vehicle
            ->vehicle
            ->compartments() ->where(function ($query) {
                $query->where('is_booked', 0)
                    ->orWhereNull('is_booked');
            });

        $data= [
            'license_plate' => $booking->driver->driver_vehicle->vehicle->license_plate ?? '',
            'total' => $booking->driver->driver_vehicle->vehicle->compartments->sum('amount') ?? "",
            'available' => $available_compartments->sum('amount') ?? "",
            'available_compartments' => CompartmentListCustomerResource::collection($available_compartments->get()) ?? ""
        ];
        dd($data);
        return view(' booking.booked_truck');
    }

    public function prepareDelivery()
    {
        return view('booking.prepare_delivery');
    }

    public function listTruck()
    {
        try{
            $booking = Booking::with('driver.driver_vehicle.vehicle')->get();

            if(!$booking)
            {
                return $this->fail('Booking not found', 200);
            }

            return $this->ok($booking);
        }catch (Exception $exception){
            report($exception);

            return $this->fail($exception->getMessage(), 500);
        }
    }
}