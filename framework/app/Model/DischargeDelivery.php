<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class DischargeDelivery extends Model
{
    protected $table='discharge_deliveries';

    protected $fillable=['discharge_id','delivery_id'];
}
