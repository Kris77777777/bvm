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
        'driver_id', 'vehicle_id', 'direction_id', 'delivery_date', 'expected_date','status', 'description'
    ];

    public function bookings()
    {
        return $this->belongsToMany(Booking::class, 'booking_compartments')->withPivot('product_id', 'customer_location_id', 'prepare_delivery_compartment_id', 'compartment_id');
    }

    public function compartments()
    {
        return $this->belongsToMany(Compartment::class, 'booking_compartments', 'prepare_delivery_id', 'prepare_delivery_compartment_id');
    }

    public function vehicle()
    {
        return $this->belongsTo(VehicleModel::class)->withTrashed();
    }

    public function direction()
    {
        return $this->belongsTo(Direction::class)->withTrashed();
    }

    public static function listAdmin($params)
    {
        return self::with('vehicle.compartments', 'direction', 'compartments', 'bookings.customer')
                    ->orderBy($params['order'], $params['sort'])
                    ->paginate(15);
    }
}
