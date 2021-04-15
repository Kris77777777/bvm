<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Commune extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'name', 
        'district_id',
        'code',
    ];
}
