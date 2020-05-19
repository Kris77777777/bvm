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
        return $this->belongsToMany(Booking::class, 'booking_compartments')->withPivot('id', 'status', 'product_id', 'customer_location_id', 'prepare_delivery_compartment_id', 'compartment_id');
    }

    public function compartments()
    {
        return $this->belongsToMany(Compartment::class, 'booking_compartments', 'prepare_delivery_id', 'prepare_delivery_compartment_id');
    }

    public function canceled_bookings()
    {
        return $this->belongsToMany(Booking::class, 'canceled_prepare_delivery_bookings')->withPivot('product_id', 'customer_location_id', 'compartment_id');
    }

    public function canceled_compartments()
    {
        return $this->belongsToMany(Compartment::class, 'canceled_prepare_delivery_bookings');
    }

    public function vehicle()
    {
        return $this->belongsTo(VehicleModel::class)->withTrashed();
    }

    public function direction()
    {
        return $this->belongsTo(Direction::class)->withTrashed();
    }

    public function trackings()
    {
        return $this->morphMany(Tracking::class, 'trackingable');
    }

    public function issues()
    {
        return $this->morphMany(Issue::class, 'from');
    }

    public function feedbacks()
    {
        return $this->morphMany(Feedback::class, 'from');
    }

    public static function listAdmin($params)
    {
        return self::select('*', 'prepare_deliveries.id as id')
            ->join('vehicles', 'vehicles.id', 'prepare_deliveries.vehicle_id')
            ->join('directions', 'directions.id', 'prepare_deliveries.direction_id')
            ->with('vehicle.compartments', 'direction', 'compartments', 'bookings.customer', 'canceled_bookings.customer', 'canceled_compartments')
            ->when(filled(request('search')), function ($q) {
                $q->whereHas('vehicle', function ($query) {

                    $query->where('license_plate','LIKE', '%' . request()->get('search') . '%');

                });
            })
            ->orderBy($params['order'], $params['sort'])
            ->paginate(15);
    }
}
