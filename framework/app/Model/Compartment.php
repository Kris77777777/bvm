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
        'description',
        'status',
        'approved_by',
        'approved_at',
        'created_by',
        'updated_by'
    ];

    protected $casts = [
        'is_booked' => 'boolean'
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
    | Scopes
    |--------------------------------------------------------------------------
    */

    public function scopeApproved($q)
    {
        return $q->where('status', 'approved');
    }

    public function scopePending($q)
    {
        return $q->where('status', 'pending');
    }
    
    public function scopeBooked($q)
    {
        return $q->where('is_booked', true);
	}

	public function scopeFree($q)
    {
        return $q->where('is_booked', false);
	}

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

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

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by')->withTrashed();
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by')->withTrashed();
    }
}
