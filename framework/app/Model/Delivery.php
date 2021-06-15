<?php

namespace App\Model;

use Carbon\Carbon;
use App\Core\Api\ListingHelper;
use App\Http\Traits\Api\DeliveryTrait; 
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Delivery extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'vehicle_id', 
        'driver_id', 
        'direction_id', 
        'product_id',
        'delivery_date', 
        'status', 
        'description',
        'second_driver_id',
        'expect_complete_delivery_date',
        'expect_return_date',
        'trip_order',
        'second_driver_mission_allowance',
        'fuel_for_mission',
        'mission_allowance',
        'seal_number',
        'delivery_note',
        'custom_delivery_note',
        'additional_mission_allowance',
        'additional_fuel_for_mission',
        'created_by',
        'updated_by',
        'approved_by'
    ];

    /*
    |--------------------------------------------------------------------------
    | Events
    |--------------------------------------------------------------------------
    */

    public static function boot()
    {
        parent::boot();

        static::updating(function ($table) {
            $table->updated_by = auth()->user()->id ?? null;
        });

        static::creating(function ($table) {
            $table->created_by = auth()->user()->id ?? null;
        });
    }

    /*
    |--------------------------------------------------------------------------
    | Accessors & Mutator
    |--------------------------------------------------------------------------
    */
    public function getTotalBalanceAttribute()
    {
        return self::where('trip_order', '<=', $this->trip_order)
                    ->where('delivery_date', '<=', $this->delivery_date)->sum('mission_allowance');
        // return self::where('trip_order', '<=', $this->trip_order)->where('id', '<=', $this->id)->sum('mission_allowance');
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by')->withTrashed();
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by')->withTrashed();
    }

    public function confirmer()
    {
        return $this->belongsTo(User::class, 'confirmed_by')->withTrashed();
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function second_driver()
    {
        return $this->belongsTo(Driver::class, 'second_driver_id');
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

    public function main_direction()
    {
        return $this->belongsTo(MainRoute::class, 'direction_id', 'id');
    }

    public function product_trackings()
    {
        return $this->morphMany(ProductInventoryTracking::class, 'productTrackable', 'able_type','able_id');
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

    /*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
    */

    public function scopeTotalAllowance($query, $params) {
        return $query->where('trip_order', '<=', $this->trip_order)
                    ->where('delivery_date', '<=', $this->delivery_date)->sum('mission_allowance');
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
            ->with(
                'vehicle.compartments', 
                'direction', 
                'compartments', 
                'bookings.customer', 
                'canceled_bookings.customer', 
                'canceled_compartments')
            ->with(['orders' => function($query) {
                $query->with('product', 'compartment', 'booking');
            }])
            ->when(filled(request('vehicle')), function ($q) {
                $q->where('vehicle_id', request('vehicle'));
            })
            ->when(filled(request('status')), function ($q) {
                $q->where('status', request('status'));
            })
            ->orderBy($params['order'], $params['sort'])
            ->paginate(15)
            ->appends([
                'vehicle' => request('vehicle') ?? '',
                'status' => request('status') ?? '',
                'sort' => request('sort'),
                'order' => request('order'),
            ]);
    }

    /**
     * ===============================================================
     * Mobile Section
     * ===============================================================
     */

    public static function listForDriver($params)
    {
        $list = self::whereIn('status', $params['status'])
                ->ownerDriver();

        if(filled($params['is_next_day'])) {
            $list = $list->whereDate('delivery_date', '>', Carbon::now());
        }

        if(filled($params['period'])) {
            if($params['period'] == 1) {
                $list = $list->whereDate('delivery_date', '>', Carbon::now()->subWeek());
            }

            if($params['period'] == 2) {
                $list = $list->whereDate('delivery_date', '>', Carbon::now()->subMonth());
            }

            if($params['period'] == 3) {
                $list = $list->whereDate('delivery_date', '>', Carbon::now()->subMonths(3));
            }
        }

        if(filled($params['from_date']) && filled($params['to_date'])) {
            $list = $list->whereDate('delivery_date', '>=', $params['from_date'])
                    ->whereDate('delivery_date', '<=', $params['to_date']);
        }

        $list = $list->orderBy('trip_order', 'asc')->orderBy('delivery_date');

        if($params['is_report']) {
            
            return $list->get();
        }

        return listLimit($list, $params);
    }

    public static function getTotalBalance($params, $delivery) {
        $list = Delivery::whereIn('status', $params['status'])
                ->ownerDriver();

        if(filled($params['is_next_day'])) {
            $list = $list->whereDate('delivery_date', '>', Carbon::now());
        }

        if(filled($params['period'])) {
            if($params['period'] == 1) {
                $list = $list->whereDate('delivery_date', '>', Carbon::now()->subWeek());
            }

            if($params['period'] == 2) {
                $list = $list->whereDate('delivery_date', '>', Carbon::now()->subMonth());
            }

            if($params['period'] == 3) {
                $list = $list->whereDate('delivery_date', '>', Carbon::now()->subMonths(3));
            }
        }

        if(filled($params['from_date']) && filled($params['to_date'])) {
            $list = $list->whereDate('delivery_date', '>=', $params['from_date'])
                    ->whereDate('delivery_date', '<=', $params['to_date']);
        }

        $total = $list->where(function ($query) use ($delivery) {
                $query->where('trip_order', '<=', $delivery->trip_order)
                ->where('delivery_date', '<=', $delivery->delivery_date);
            })->sum('mission_allowance');

        return $total;
    }
}
