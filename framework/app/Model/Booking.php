<?php

namespace App\Model;

use App\Core\Api\ListingHelper;
use App\Http\Traits\Api\BookingTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Booking extends Model
{
    use SoftDeletes;
    use BookingTrait;

    protected $fillable = [
        'customer_location_id', 'customer_id', 'driver_id', 'status', 'expected_at'
    ];

    public function customer_location()
    {
        return $this->belongsTo(CustomerLocation::class);
    }

    public static function listSuggestionDriver($params)
    {
        $customer_location= CustomerLocation::with('directions')
                                            ->where('customer_id', $params['customer_location_id'])
                                            ->find($params['customer_location_id']);

        if(!$customer_location) {
            return false;
        }

        return Driver::whereDriverCanBookByCustomerLocationDirections($customer_location->directions->pluck('id'))->get();
    }
}
