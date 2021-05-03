<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Compartment extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name', 
        'vehicle_id', 
        'amount', 
        'is_booked', 
        'description'
    ];

    protected $casts = [
        'is_booked' => 'boolean'
    ];

    /** ========================== Relationships =========================== */

    public function bookings()
    {
        return $this->belongsToMany(Booking::class, 'orders');
    }

    public function pending_bookings()
    {
        return $this->belongsToMany(Booking::class, 'orders')->whereIn('bookings.status', ['pending'])->withPivot(['customer_location_id', 'product_id']);
    }

    public function vehicle()
    {
        return $this->belongsTo(VehicleModel::class, 'vehicle_id');
    }

    public function deliveries()
    {
        return $this->belongsToMany(Delivery::class, 'orders', 'delivery_compartment_id', 'delivery_id')->whereNotIN('deliveries.status', ['completed', 'arrived_in_parking']);
    }
}
