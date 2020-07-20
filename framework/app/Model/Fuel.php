<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Fuel extends Model
{
    protected $fillable=['fuel_for_mission',
            'extra_mission_allowance',
            'request_extra_fuel_mission',
            'approved_by',
            'checked_by',
            'vehicle_id',
            'delivery_id',
            'noted'
            ,'pump_consumption',
            'default_mission_allowance',
            'pump_built_in',
            'fuel_consumption',
            'pump_required',
            'trip_distance',
    ];

    public function delivery(){
        return $this->belongsTo(Delivery::class);
    }
    function vehicle(){
        return $this->belongsTo(VehicleModel::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by')->withTrashed();
    }

    public function checker()
    {
        return $this->belongsTo(User::class, 'checked_by')->withTrashed();
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by')->withTrashed();
    }
}
