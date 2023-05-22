<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'booking_id', 
        'compartment_id', 
        'product_id', 
        'customer_location_id', 
        'status', 
        'amount', 
        'note', 
        'delivery_id',
        'start_date',
        'arrive_date',
        'drop_off_date',
        'finish_date',
        'arrive_thirty_km_date'
    ];

    public function booking()
    {
        return $this->belongsTo(Booking::class)->withTrashed();
    }

    public function delivery()
    {
        return $this->belongsTo(Delivery::class);
    }

    public function compartment()
    {
        return $this->belongsTo(Compartment::class)->withTrashed();
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function customer_location()
    {
        return $this->belongsTo(CustomerLocation::class)->withTrashed();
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

    public function product_trackings()
    {
        return $this->morphMany(ProductInventoryTracking::class, 'productTrackable', 'able_type','able_id');
    }

    public function location()
    {
        return $this->belongsTo(Station::class, 'customer_location_id', 'id');
    }

    public function customer()
    {
        return $this->hasOneThrough(
            Customer::class, 
            Station::class, 
            'id', 
            'id',
            'customer_location_id',
            'customer_id'
        );
    }

    public function truck()
    {
        return $this->hasOneThrough(
            VehicleModel::class, 
            Delivery::class, 
            'id', 
            'id',
            'delivery_id',
            'vehicle_id'
        );
    }

    public function driver()
    {
        return $this->hasOneThrough(
            Driver::class, 
            Delivery::class, 
            'id', 
            'id',
            'delivery_id',
            'driver_id'
        );
    }

    public function scopeOwnerDriver($q)
    {
        return $q->whereHas('delivery', function($q) {
            $q->where('driver_id', auth()->user()->id)
            ->orWhere('second_driver_id', auth()->user()->id);
        });
    }

    public function scopeOwnerCustomer($q)
    {
        return $q->whereHas('booking', function($q) {
            $q->where('customer_id', auth()->user()->id);
        });
    }
}
