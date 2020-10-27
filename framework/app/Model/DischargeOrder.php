<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class DischargeOrder extends Model
{
    protected $table="discharge_orders";

    protected $fillable=['order_id','discharge_id'];
}
