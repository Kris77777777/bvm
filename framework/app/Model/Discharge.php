<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Discharge extends Model
{
    protected $fillable=['description','image','type','description_kh'];

    public function deliveries()
    {
        $this->belongsToMany(Delivery::class,'discharge_deliveries');
    }
}
