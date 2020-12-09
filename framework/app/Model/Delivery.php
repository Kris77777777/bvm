<?php

namespace App\Model;

use App\Http\Traits\Api\DeliveryTrait; 
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Core\Api\ListingHelper;

class Delivery extends Model
{
    use SoftDeletes;
    use DeliveryTrait;

    protected $fillable = [
        'vehicle_id', 
        'driver_id', 
        'direction_id', 
        'delivery_date', 
        'expected_date',
        'status', 
        'description', 
        'seal_number', 
        'warehouse_export_card', 
        'second_driver', 
        'customs_card',
        'expected_completed_delivery_date',
        'driver_id'
    ];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function secondDriver()
    {
        return $this->belongsTo(Driver::class, 'second_driver');
    }

    public function bookings()
    {
        return $this->belongsToMany(Booking::class, 'orders')->withPivot('id', 'status', 'product_id', 'customer_location_id', 'delivery_compartment_id', 'compartment_id');
    }

    public function compartments()
    {
        return $this->belongsToMany(Compartment::class, 'orders', 'delivery_id', 'delivery_compartment_id');
    }

    public function canceled_bookings()
    {
        return $this->belongsToMany(Booking::class, 'canceled_deliveries')->withPivot('product_id', 'customer_location_id', 'compartment_id');
    }

    public function canceled_compartments()
    {
        return $this->belongsToMany(Compartment::class, 'canceled_deliveries');
    }

    public function vehicle()
    {
        return $this->belongsTo(VehicleModel::class)->withTrashed();
    }

    public function direction()
    {
        return $this->belongsTo(Direction::class)->withTrashed();
    }

    public function fuel(){
        return $this->hasone(Fuel::class);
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

    public function scopeOwnerDriver($q)
    {
        return $q->where('driver_id', auth()->user()->id);
    }

    public static function listAdmin($params)
    {
        return self::select('*', 'deliveries.id as id')
            ->join('vehicles', 'vehicles.id', 'deliveries.vehicle_id')
            ->join('directions', 'directions.id', 'deliveries.direction_id')
            ->with('vehicle.compartments', 'direction', 'compartments', 'bookings.customer', 'canceled_bookings.customer', 'canceled_compartments')
            ->when(filled(request('search')), function ($q) {
                $q->whereHas('vehicle', function ($query) {

                    $query->where('license_plate','LIKE', '%' . request()->get('search') . '%');

                });
            })
            ->orderBy($params['order'], $params['sort'])
            ->paginate(15)
            ->appends([
                'search' => request('search'),
                'sort' => request('sort'),
                'order' => request('order'),
            ]);
    }

    public static function listDriver($params)
    {
        $date_operation = $params['is_next_day'] ? ">" : "<=";

        $list = self::with('fuel')
                ->whereHas('fuel', function ($q){
                    $q->where('approved_by', '<>', NULL);
                })
                ->whereDate('delivery_date', $date_operation, now())
                ->whereIn('status', ['confirmed', 'start_delivery'])
                ->whereNotIn('status', ['arrived_in_parking', 'return'])->ownerDriver();

        return ListingHelper::getListBySortLimit($list, $params);
    }

}
