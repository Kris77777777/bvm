<?php

namespace App\Model;

use App\Http\Traits\Api\CustomerLocationTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CustomerLocation extends Model
{
    use SoftDeletes, CustomerLocationTrait;

    protected $fillable = [
        'customer_id', 'latitude', 'longitude','village','commune','district','province','home_number'
    ];

    public function directions()
    {
        return $this->belongsToMany(Direction::Class, 'customer_location_directions');
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

}
