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
        'customer_location_id', 'customer_id', 'driver_id', 'status','expected_at', 'note', 'is_quick_booking'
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
        return $this->belongsToMany(Compartment::class, 'booking_compartments')->withPivot('product_id');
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

    public function getCanConfirmAttribute()
    {
        return !!$this->compartments->count();
    }

    public static function listSuggestionDriver($params)
    {
        $customer_location = CustomerLocation::with('directions')
                                            ->where('customer_id', $params['customer_id'])
                                            ->find($params['customer_location_id']);

        if (!$customer_location) {
            return false;
        }

        return Driver::whereDriverCanBookByCustomerLocationDirections($customer_location->directions->pluck('id'))->get();
    }

    public static function listSuggestionDriverByBooking($params)
    {
        $customer_location = CustomerLocation::with('directions')
                                            ->where('customer_id', $params['customer_id'])
                                            ->find($params['customer_location_id']);

        if (!$customer_location) {
            return false;
        }

        return Driver::whereDriverCanBookByCustomerLocationDirectionsAndByBooking($customer_location->directions->pluck('id'), $params['booking_id'])->get();
    }
}
