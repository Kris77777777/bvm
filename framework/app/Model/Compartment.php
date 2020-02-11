<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Compartment extends Model
{
    protected $fillable = [
        'name', 'vehicle_id', 'amount'
    ];

    public function bookings()
    {
        return $this->belongsToMany(Booking::class, 'booking_compartments');
    }
}
