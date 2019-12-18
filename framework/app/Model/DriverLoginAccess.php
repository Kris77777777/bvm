<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class DriverLoginAccess extends Model
{
    protected $fillable = [
        'id', 'authorized_token', 'access_token', 'expired_date', 'customer_id', 'log_date', 'created_at', 'updated_at'
    ];
}
