<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class CustomerLocationDirection extends Model
{
    protected $fillable = [
        'customer_location_id','direction_id'
    ];
}
