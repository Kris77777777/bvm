<?php

namespace App\Model;

use App\Http\Traits\Api\CustomerLocationTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CustomerLocation extends Model
{
    use SoftDeletes, CustomerLocationTrait;

    protected $fillable = [
        'customer_id',
        'sub_customer_id', 
        'direction_id', 
        'latitude', 
        'longitude',
        'village_id',
        'commune_id',
        'district_id',
        'province_id',
        'home_number',
        'location_code',
        'client_no',
        'number_of_location',
        'client_no_shortcut',
        'station_id',
        'delivery_location_no',
        'sub_client',
        'street_no',
        'km','contact_no',
        'nature_of_truck_delivery',
        'address',
        'logo',
        'mission_allowance'
    ];

    public function direction()
    {
        return $this->belongsTo(Direction::Class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function province(){
        return $this->belongsTo(Province::class);
    }

    public function district(){
        return $this->belongsTo(District::class, 'district_id');
    }

    public function commune(){
        return $this->belongsTo(Commune::class, 'commune_id');
    }

    public function village(){
        return $this->belongsTo(Village::class, 'village_id');
    }

    public function station(){
        return $this->belongsTo(Station::class);
    }

    public function sub_customer()
    {
        return $this->belongsTo(SubCustomer::class);
    }
}
