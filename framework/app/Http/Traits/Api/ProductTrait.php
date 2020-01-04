<?php

namespace App\Http\Traits\Api;

use App\Core\Api\ListingHelper;

trait ProductTrait
{
    public static function listCustomer($params)
    {
        return ListingHelper::getListBySortLimit(self::active(), $params);
    }
}