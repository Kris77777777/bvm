<?php

namespace App\Http\Traits\Api;

trait FeedbackTrait
{
    public static function createCustomer($request)
    {
        self::create($request->only('booking_id', 'is_confirmed_off_load', 'status', 'note') + [
            'customer_id' => auth()->user()->id ?? null
        ]);
    }
}