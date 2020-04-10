<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class CanceledPrepareDeliveryBooking extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'booking_id', 'compartment_id', 'product_id', 'customer_location_id', 'prepare_delivery_id'
    ];

    public function booking()
    {
        return $this->belongsTo(Booking::class)->withTrashed();
    }

    public function compartment()
    {
        return $this->belongsTo(Compartment::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function customer_location()
    {
        return $this->belongsTo(CustomerLocation::class)->withTrashed();
    }
}
