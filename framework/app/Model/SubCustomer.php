<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class SubCustomer extends Model
{
    protected $fillable = [
        'name','gender', 'email', 'password', 'customer_no', 'phone', 'address', 'customer_id'
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public  function customer_locations(){
        return $this->hasMany("App\Model\CustomerLocation");
    }
}
