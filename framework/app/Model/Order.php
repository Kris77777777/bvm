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
        'approaching_date',
        'arrive_date',
        'discharge_date',
        'finish_date'
    ];

    public function discharges()
    {
        return $this->belongsToMany(Discharge::class,'discharge_orders');
    }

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

    public function scopeOwnerDriver($q)
    {
        return $q->whereHas('delivery', function($q) {
            $q->where('driver_id', auth()->user()->id);
        });
    }

    public function scopeOwnerCustomer($q)
    {
        return $q->whereHas('booking', function($q) {
            $q->where('customer_id', auth()->user()->id);
        });
    }
}
