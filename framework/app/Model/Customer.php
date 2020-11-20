<?php

namespace App\Model;

use App\Http\Traits\Api\CustomerTrait;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;
use Kodeine\Metable\Metable;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Customer extends Authenticatable
{
    use Metable;
    use SoftDeletes;
    use Notifiable;
    use CustomerTrait;

    protected $dates = ['deleted_at'];

    protected $metaTable = 'customer_metas'; //optional.

    protected $fillable = [
        'name', 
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
        'created_by',
        'updated_by',
        'approved_by'  
    ];

    protected $hidden = ['password'];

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
        return $q->where('is_approve', 1);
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
    
}
