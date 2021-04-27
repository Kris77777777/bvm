<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class District extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'name', 
        'name_kh',
        'province_id',
        'code',
    ];
}
