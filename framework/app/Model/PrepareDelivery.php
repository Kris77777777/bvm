<?php

namespace App\Model;

use App\Http\Traits\Api\PrePareDeliveryTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PrepareDelivery extends Model
{
    use SoftDeletes;
    use PrePareDeliveryTrait;

    protected $fillable = [
        'driver_id', 'direction_id', 'delivery_date', 'return_date','status', 'description'
    ];

    public function bookings()
    {
        return $this->belongsToMany(Booking::class, 'prepare_delivery_bookings');
    }
}
