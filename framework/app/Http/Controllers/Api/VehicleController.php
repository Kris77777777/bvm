<?php

namespace App\Http\Controllers\Api;

use App\Http\Resources\Driver\DriverListSuggestionCustomerResource;
use App\Http\Resources\Driver\DriverShowSuggestionCustomerResource;
use App\Model\Driver;
use App\Model\VehicleModel;
use DB;
use Exception;

class VehicleController extends ApiController
{
    public function listSuggestionCustomer()
    {
        try {
            $this->getParams();
            $this->params['customer_location_id'] = request()->get('customer_location_id');

            $vehicles = VehicleModel::listSuggestionCustomer($this->params);

            if(!$vehicles) {
                return $this->fail('Customer Location Not Found');
            }

            return $this->ok(DriverListSuggestionCustomerResource::collection($vehicles));
        } catch (Exception $e) {
            report($e);
            return $this->fail($e->getMessage(), 500);
        }
    }

    public function showSuggestionCustomer($id)
    {
        try {
            $driver = Driver::with('bookings.customer_location.directions', 'driver_vehicle.vehicle.compartments')
                            ->whereHas('driver_vehicle.vehicle.compartments', function ($query) {
                                $query->where('compartments.is_booked', 0)
                                    ->orWhereNull('compartments.is_booked');
                            })
                            ->find($id);

            if(!$driver) {
                return $this->fail('Vehicle Not Found');
            }

            return $this->ok(new DriverShowSuggestionCustomerResource($driver));
        } catch (Exception $e) {
            report($e);
            return $this->fail($e->getMessage(), 500);
        }
    }
}
