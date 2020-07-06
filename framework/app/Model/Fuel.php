<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Fuel extends Model
{
    protected $fillable=['fuel_for_mission', 'extra_mission_allowance', 'request_extra_fuel_mission', 'approved_by', 'checked_by', 'underground_tank', 'vehicle_id', 'delivery_id', 'noted'];
}
