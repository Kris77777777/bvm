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
        'name', 'email', 'password','customer_no'
    ];

    protected $hidden = ['password'];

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
}
