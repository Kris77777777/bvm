<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class StationType extends Model
{
    protected $fillable=['name','noted'];
    protected $table='station_type';

    public function stations(){
        return $this->belongsToMany(Station::class, 'selected_station_types');
    }
}
