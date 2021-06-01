<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class StockAdjustmentType extends Model
{
    protected $fillable = [
        'name'
    ];

    public $timestamps = false;
}
