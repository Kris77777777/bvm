<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Province extends Model
{
    protected $fillable=['code','name','noted','noted_kh','name_kh'];

    public  function customer_locations(){
        return $this->hasMany("App\Model\CustomerLocation");
    }
}
