<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Tank extends Model
{
    protected $fillable=['product_by_airbag','product_by_airbag_kh','maximum_oil_height','maximum_storage_capacity','non_recoverable_amount','the_amount_of_oil_in_the_air','mt'];
}
