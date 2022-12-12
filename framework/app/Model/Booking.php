<?php

namespace App\Model;

use App\Http\Traits\Api\BookingTrait;
use Illuminate\Database\Eloquent\Model;
use App\Http\Traits\BuilderWhenHelperTrait;
use Illuminate\Database\Eloquent\SoftDeletes;

class Booking extends Model
{
    use SoftDeletes,
        BookingTrait,
        BuilderWhenHelperTrait;

    protected $fillable = [
        'customer_id',
        'vehicle_id',
        'status',
        'expect_delivery_date', 
        'note',
        'booking_date',
        'phone_number',
        'created_by',
        'updated_by',
        'approved_by'
    ];

    protected $appends = [
        'can_confirm'
    ];

    /*
    |--------------------------------------------------------------------------
    | Boot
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
    | Scopes
    |--------------------------------------------------------------------------
    */
    public function scopeApproved($q)
    {
        return $q->where('status', 'approved');
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function compartments()
    {
        return $this->belongsToMany(Compartment::class, 'orders')->withPivot('id', 'product_id', 'customer_location_id', 'status')->withTrashed();
    }

    public function products()
    {
        return $this->belongsToMany(Product::class, 'orders')->withPivot('compartment_id', 'amount');
    }

    public function driver()
    {
        return $this->belongsTo(Driver::class);
    }

    public function vehicle()
    {
        return $this->belongsTo(VehicleModel::class, 'vehicle_id');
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

    public function getCanConfirmAttribute()
    {
        return !!$this->compartments->count();
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by')->withTrashed();
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by')->withTrashed();
    }

    public function deliveries()
    {
        return $this->belongsToMany(Delivery::class, 'orders');
    }

    /**
     * Check if the booking is started delivery
     *
     * @return boolean
     */
    public function startedDelivery()
    {
        $delivery = $this->deliveries()->first();
        if ($delivery) {
            return in_array($delivery->status, [
                config('delivery.status.start_delivery'),
                config('delivery.status.arrived_in_parking'),
                config('delivery.status.return'),
                config('delivery.status.completed'),
            ]);
        }

        return false;
    }

    /*
    |--------------------------------------------------------------------------
    | Static functions
    |--------------------------------------------------------------------------
    */

    public static function listSuggestionDriver($params)
    {
        $customer_location = CustomerLocation::where('customer_id', $params['customer_id'])
                                            ->find($params['customer_location_id']);

        if (!$customer_location) {
            return false;
        }

        return Driver::whereDriverCanBookByCustomerLocationDirections($customer_location->direction_id)->get();
    }

    public static function listSuggestionDriverByBooking($params)
    {
        $customer_location = CustomerLocation::where('customer_id', $params['customer_id'])
                                            ->find($params['customer_location_id']);

        if (!$customer_location) {
            return false;
        }

        return Driver::whereDriverCanBookByCustomerLocationDirectionsAndByBooking($customer_location->direction_id, $params['booking_id'])->get();
    }
}
