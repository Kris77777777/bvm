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

    public function driver()
    {
        return $this->belongsTo(Driver::class);
    }

    public function direction()
    {
        return $this->belongsTo(Direction::class)->withTrashed();
    }

    public static function listAdmin($params)
    {
        return self::with('driver.driver_vehicle.vehicle.compartments', 'direction', 'bookings')
            ->orderBy($params['order'], $params['sort'])
            ->paginate(15);
    }
}
