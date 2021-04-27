<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Province extends Model
{
    protected $fillable=[
        'code',
        'name',
        'name_kh',
    ];

    public $timestamps = false;
}
