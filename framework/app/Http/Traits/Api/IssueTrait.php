<?php

namespace App\Http\Traits\Api;

trait IssueTrait
{
    public static function createCustomer($request)
    {
        self::create($request->only('booking_id', 'issue') + [
            'customer_id' => auth()->user()->id ?? null
        ]);
    }
}