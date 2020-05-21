<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class CustomerLocationSubCustomer extends Model
{
    protected $table='customer_location_sub_customers';

    protected $fillable=['customer_location_id','sub_customer_id'];
}
