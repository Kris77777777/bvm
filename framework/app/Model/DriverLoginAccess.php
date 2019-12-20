<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class DriverLoginAccess extends Model
{
    protected $fillable = [
        'id', 'authorized_token', 'access_token', 'expired_date', 'driver_id', 'log_date', 'created_at', 'updated_at'
    ];

    public function driver() {
        return $this->belongsTo(Driver::class);
    }
}
