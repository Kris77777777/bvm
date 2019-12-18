<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;
use Kodeine\Metable\Metable;

class Driver extends Model
{
    use Metable;
    use SoftDeletes;
    use Notifiable;

    protected $dates = ['deleted_at'];

    protected $metaTable = 'driver_metas'; //optional.

    protected $fillable = [
        'name', 'email', 'password',
    ];

    protected $hidden = ['password'];

    protected function getMetaKeyName() {
        return 'driver_id'; // The parent foreign key
    }

    public function driver_data() {
        return $this->hasMany("App\Model\DriverMeta", 'driver_id', 'id')->withTrashed();
    }

    public function driver_vehicle() {
        return $this->hasOne("App\Model\DriverVehicleModel", "driver_id", "id");
    }

    public function vehicle_detail() {
        return $this->hasMany('App\Model\VehicleModel', 'user_id', 'id')->withTrashed();
    }
}
