<?php

namespace App\Http\Traits\Api;

use App\Core\Api\ListingHelper;
use App\Model\Compartment;
use App\Model\CustomerLocation;
use App\Model\Driver;

trait VehicleTrait
{
    public static function listSuggestionCustomer($params)
    {
        $customer_location= CustomerLocation::where('customer_id', auth()->user()->id)->find($params['customer_location_id']);

        if(!$customer_location) {
            return false;
        }

        $drivers = Driver::whereDriverCanBookByCustomerLocationDirections($customer_location->direction_id);

        return ListingHelper::getListBySortLimit($drivers, $params)
                            ->filter(function ($driver) use ($customer_location) {
                                $compartment = $driver->driver_vehicle->vehicle->compartments[0] ?? null;

                                if(!$compartment) {
                                   return false;
                                }

                                // $direction_id = Compartment::getDirectionOfVehicle($compartment);

                                // return $direction_id == null || $customer_location->direction_id == $direction_id;
                                return true;
                            });
    }
}