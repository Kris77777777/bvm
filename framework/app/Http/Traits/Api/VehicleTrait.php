<?php

namespace App\Http\Traits\Api;

use App\Core\Api\ListingHelper;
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

        $driver = Driver::whereDriverCanBookByCustomerLocationDirections($customer_location->direction_id);

        return ListingHelper::getListBySortLimit($driver, $params);
    }
}