<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class QuickBookingProduct extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'product_id', 'booking_id', 'amount'
    ];
}
