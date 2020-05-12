<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Station extends Model
{
    protected $fillable=['code','name','maximum_storage_capacity','name_kh'];

    public  function customer_locations(){
        return $this->hasMany("App\Model\CustomerLocation");
    }

    public function station_types(){
        return $this->belongsToMany(StationType::class, 'selected_station_types');
    }
}
