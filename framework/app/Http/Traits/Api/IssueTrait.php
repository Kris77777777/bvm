<?php

namespace App\Http\Traits\Api;

use App\Model\Booking;
use App\Model\Customer;
use App\Model\Driver;
use App\Model\Delivery;

trait IssueTrait
{
    public static function createCustomer($request)
    {
        self::create($request->only('booking_id', 'issue') + [
            'user_id' => auth()->user()->id ?? null,
            'user_type' => Customer::class
        ]);
    }

    public static function createDriver($request)
    {
//        self::create($request->only('delivery_id', 'issue') + [
//            'user_id' => auth()->user()->id ?? null,
//            'user_type' => Driver::class
//        ]);
        foreach ($request->issues as $trip_issue)
        {
            self::create([
                'user_type' => Driver::class,
                'user_id' => auth()->user()->id ?? null,
                'from_type' => Booking::class,
                'from_id' => $trip_issue['delivery_id'],
                'trip_issue_id' => $trip_issue['trip_issue_id'],
            ]);
        }
    }
}