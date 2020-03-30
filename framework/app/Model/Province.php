<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Province extends Model
{
    protected $fillable=['code','name','noted'];

    public  function customer_locations(){
        return $this->hasMany("App\Model\CustomerLocation");
    }
}
