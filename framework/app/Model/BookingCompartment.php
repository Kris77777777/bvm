<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class BookingCompartment extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'booking_id', 'compartment_id', 'product_id', 'customer_location_id'
    ];
}
