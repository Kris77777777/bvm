<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class CustomerLocationDirection extends Model
{
    public $timestamps = false;
    protected $fillable = [
        'customer_location_id','direction_id'
    ];
}
