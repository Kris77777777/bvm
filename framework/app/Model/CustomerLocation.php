<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CustomerLocation extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'customer_id', 'latitude', 'longitude', 'address'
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
