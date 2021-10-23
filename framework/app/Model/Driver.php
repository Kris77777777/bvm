<?php

namespace App\Model;

use App\Http\Traits\Api\DriverTrait;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;
use Kodeine\Metable\Metable;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Driver extends Authenticatable
{
    // use Metable;
    use SoftDeletes;
    use Notifiable;
    use DriverTrait;

    protected $dates = ['deleted_at'];

    // protected $metaTable = 'driver_metas'; //optional.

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
        'is_active',
        'is_approved',
        'approved_by',
        'approved_at',
        'created_by',
        'updated_by',
        'latitude',
        'longitude'
    ];

    public $casts = [
        'is_active' => 'boolean',
        'is_approved' => 'boolean',
        'status' => 'boolean'
    ];

    protected $hidden = ['password'];

    /*
    |--------------------------------------------------------------------------
    | Events
    |--------------------------------------------------------------------------
    */

    public static function boot()
    {
        parent::boot();

        static::updating(function ($table) {
            $table->updated_by = auth()->user()->id ?? null;
        });

        static::creating(function ($table) {
            $table->created_by = auth()->user()->id ?? null;
        });
    }

    /*
    |--------------------------------------------------------------------------
    | Accessor & Mutator
    |--------------------------------------------------------------------------
    */
    public function getNameAttribute()
    {
        return "{$this->first_name} {$this->last_name}";
    }

    public function setPasswordAttribute($value)
    {
        if(filled($value))
            return $this->attributes['password'] = bcrypt($value);
    }

    protected function getMetaKeyName() {
        return 'driver_id'; // The parent foreign key
    }

    public function setStatusAttribute($value)
    {
        $this->attributes['status'] = $value;
        $this->attributes['is_active'] = $value ? true : false;
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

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

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by')->withTrashed();
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by')->withTrashed();
    }

    public function driver_additional_informations(){
        return $this->hasMany(DriverAdditionalInformation::class, 'driver_id');
    }

    public function images()
    {
        return $this->morphMany(Media::class, 'media', 'mediable_type', 'mediable_id')->where('file_type', 'image');
    }

    public function documents()
    {
        return $this->morphMany(Media::class, 'media', 'mediable_type', 'mediable_id')->where('file_type', 'file');
    }

    public function trip_issue() 
    {
        return $this->morphOne('driver');
    }
}
