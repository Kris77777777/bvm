<?php

namespace App\Http\Traits\Api;

use App\Core\Api\ListingHelper;
use App\Model\CustomerLocation;
use App\Model\Driver;

trait VehicleTrait
{
    public static function listSuggestionCustomer($params)
    {
        $customer_location= CustomerLocation::with('directions')->find($params['customer_location_id']);

        if(!$customer_location) {
            return false;
        }

        $driver = Driver::whereDriverCanBookByCustomerLocationDirections($customer_location->directions->pluck('id'));

        return ListingHelper::getListBySortLimit($driver, $params);
    }
}