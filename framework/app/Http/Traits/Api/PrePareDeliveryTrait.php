<?php

namespace App\Http\Traits\Api;

trait PrePareDeliveryTrait
{
    public function scopeOwnerDriver($query)
    {
        return $query->where('driver_id', auth()->user()->id);
    }
}