<?php

namespace App\Http\Traits\Api;

use App\Model\Customer;
use App\Model\Driver;

trait FeedbackTrait
{
    public static function createCustomer($request)
    {
        self::create($request->only('booking_id', 'is_confirmed_off_load', 'status', 'note') + [
            'user_id' => auth()->user()->id ?? null,
            'user_type' => Customer::class
        ]);
    }

    public static function createDriver($request)
    {
        self::create($request->only('prepare_delivery_id', 'is_confirmed_off_load', 'status', 'note') + [
            'user_id' => auth()->user()->id ?? null,
            'user_type' => Driver::class
        ]);
    }
}