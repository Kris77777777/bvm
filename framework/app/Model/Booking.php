<?php

namespace App\Model;

use App\Http\Traits\Api\BookingTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Booking extends Model
{
    use SoftDeletes;
    use BookingTrait;

    protected $fillable = [
        'customer_id', 'customer_location_id', 'status','expected_at', 'note', 'is_quick_booking', 'created_from_type'
    ];

    protected $appends = [
        'can_confirm'
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function customer_location()
    {
        return $this->belongsTo(CustomerLocation::class);
    }

    public function compartments()
    {
        return $this->belongsToMany(Compartment::class, 'booking_compartments')->withPivot('id', 'product_id', 'customer_location_id', 'status')->withTrashed();
    }

    public function products()
    {
        return $this->belongsToMany(Product::class, 'booking_compartments')->withPivot('compartment_id');
    }

    public function quick_booking_products()
    {
        return $this->belongsToMany(Product::class, 'quick_booking_products')->withPivot('amount');
    }

    public function driver()
    {
        return $this->belongsTo(Driver::class);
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
