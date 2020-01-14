<?php

namespace App\Model;

use App\Http\Traits\Api\BookingTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Booking extends Model
{
    use SoftDeletes;
    use BookingTrait;

    protected $fillable = [
        'customer_location_id', 'customer_id', 'driver_id', 'status', 'expected_at'
    ];

    public function customer_location()
    {
        return $this->belongsTo(CustomerLocation::class);
    }
}
