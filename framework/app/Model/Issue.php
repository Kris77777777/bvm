<?php

namespace App\Model;

use App\Http\Traits\Api\IssueTrait;
use Illuminate\Database\Eloquent\Model;

class Issue extends Model
{
    use IssueTrait;

    protected $fillable = [
        'user_id', 'user_type', 'booking_id', 'prepare_delivery_id', 'issue', 'read'
    ];
}
