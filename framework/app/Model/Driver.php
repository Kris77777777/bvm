<?php

namespace App\Model;

use App\Http\Traits\Api\DriverTrait;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;
use Kodeine\Metable\Metable;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Driver extends Authenticatable
{
    use Metable;
    use SoftDeletes;
    use Notifiable;
    use DriverTrait;

    protected $dates = ['deleted_at'];

    protected $metaTable = 'driver_metas'; //optional.

    protected $fillable = [
        'first_name', 
        'last_name', 
        'vehicle_id',
        'password', 
        'phone_number',
        'license_type',
        'license_number',
        'license_issue_date',
        'license_expiry_date',
        'gender',
        'status',
        'image',
        'reference',
        'is_active'
    ];

    public $casts = [
        'is_active' => 'boolean'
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

    public function compartments()
    {
        return $this->hasManyThrough(Compartment::class, VehicleModel::class, 'id', 'vehicle_id');
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function vehicle()
    {
        return $this->belongsTo(VehicleModel::class, 'vehicle_id');
    }
}
