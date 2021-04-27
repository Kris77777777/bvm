<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Village extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'name', 
        'name_kh',
        'commune_id',
        'code'
    ];
}
