<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class SelectedStationType extends Model
{
    public $timestamps = false;

    protected $fillable=['station_id','station_type_id'];

    protected $table='selected_station_types';
}
