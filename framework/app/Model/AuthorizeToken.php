<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class AuthorizeToken extends Model
{
    /**
     * @var array
     */
    protected $fillable = [
        'id', 'token', 'device_id', 'device_info', 'device_name', 'device_os', 'expired_date', 'push_token',
        'created_at', 'updated_at'
    ];
}
