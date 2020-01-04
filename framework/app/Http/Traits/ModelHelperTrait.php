<?php

namespace App\Http\Traits;

trait ModelHelperTrait
{
    public static function scopeActive($query)
    {
        return $query->where('status', 1);
    }
}