<?php

namespace App\Http\Controllers;


use App\Model\Booking;
use App\Http\Resources\Compartment\CompartmentListCustomerResource;

class DeliveryController extends Controller {
    public function index()
    {
        return view(' daily_transaction.index');
    }

    public function prepareDelivery()
    {
        return view('daily_transaction.prepare_delivery');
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
    public function detail(){
        return view('daily_transaction.detail');
    }
}