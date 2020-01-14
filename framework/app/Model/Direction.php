<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Direction extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name', 'description'
    ];
    public function customerLocations(){
        return $this->belongsToMany(CustomerLocation::Class, 'customer_location_directions');
    }
}
