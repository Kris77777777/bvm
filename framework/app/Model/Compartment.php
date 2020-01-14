<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Compartment extends Model
{
    protected $fillable = [
        'name', 'vehicle_id', 'amount'
    ];
}
