<?php

namespace App\Http\Traits\Api;

use App\Core\Api\ListingHelper;

trait CustomerLocationTrait
{
    public static function listCustomer($params)
    {
        return ListingHelper::getListBySortLimit(self::where('customer_id', auth()->user()->id), $params);
    }
}