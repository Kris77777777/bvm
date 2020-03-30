<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Station extends Model
{
    protected $fillable=['code','name','maximum_storage_capacity'];

    public  function customer_locations(){
        return $this->hasMany("App\Model\CustomerLocation");
    }
}
