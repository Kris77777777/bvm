<?php

namespace App\Model;

use App\Http\Traits\Api\CustomerTrait;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;
use Kodeine\Metable\Metable;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Customer extends Authenticatable
{
    use SoftDeletes;
    use Notifiable;
    use CustomerTrait;

    protected $dates = ['deleted_at'];

    protected $metaTable = 'customer_metas'; //optional.

    protected $fillable = [
        'name', 
        'name_kh', 
        'email', 
        'password',
        'phone_number',
        'customer_no',
        'id_image',
        'id_issued_date',
        'id_expiry_date',
        'credit_term',
        'credit_limit',
        'contract_number',
        'contract_expriy_date',
        'billing_address',
        'is_approve',
        'customer_type',
        'customer_category_id', 
        'id_number',
        'id_type',   
        'gender',
        'province_id',
        'district_id',
        'commune_id',
        'village_id',
        'st_house_number',
        'represent_legal_id_date',
        'represent_legal_id_expiry_date',
        'represent_legal_id_number',
        'represent_legal_id_type',
        'representative_full_name',
        'patent_number',
        'registration_number',
        'wholesaler_id',
        'wholesaler_name',
        'customer_location_code',
        'customer_reference',
        'image',
        'created_by',
        'updated_by',
        'approved_by'  
    ];

    protected $hidden = ['password'];

    protected $casts = [
        'is_approve' => 'boolean'
    ];

    /*
    |--------------------------------------------------------------------------
    | Boot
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

    public function scopeApproved($q)
    {
        return $q->where('is_approve', true);
    }
    

    protected function getMetaKeyName() {
        return 'customer_id'; // The parent foreign key
    }

    public function customer_datas() {
        return $this->hasMany("App\Model\CustomerMeta", 'customer_id', 'id')->withTrashed();
    }
    public  function customer_locations(){
        return $this->hasMany("App\Model\CustomerLocation");
    }

    public function sub_customers(){
        return $this->hasMany('App\Model\SubCustomer');
    }

    public function bookings(){
        return $this->hasMany("App\Model\Booking");
    }

    public function creator(){
        return $this->belongsTo(User::class, 'created_by')->withTrashed();
    }

    public function approver(){
        return $this->belongsTo(User::class, 'approved_by')->withTrashed();
    }

    public function customer_additional_informations(){
        return $this->hasMany(CustomerAdditionalInformation::class, 'customer_id');
    }

    public function province(){
        return $this->belongsTo(Province::class, 'province_id');
    }

    public function stations(){
        return $this->hasMany(Station::class, 'customer_id', 'id');
    }

    public function images()
    {
        return $this->morphMany(Media::class, 'media', 'mediable_type', 'mediable_id')->where('file_type', 'image');
    }

    public function documents()
    {
        return $this->morphMany(Media::class, 'media', 'mediable_type', 'mediable_id')->where('file_type', 'file');
    }

    public function premise_type()
    {
        return $this->hasOneThrough(
            PremiseType::class, 
            Station::class, 
            'customer_id', 
            'id',
            'id',
            'premise_type_id'
        );
    }

    public function station_type()
    {
        return $this->hasOneThrough(
            StationType::class, 
            Station::class, 
            'customer_id', 
            'id',
            'id',
            'station_type_id'
        );
    }
}
