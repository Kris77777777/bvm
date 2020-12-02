<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Village extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'name', 
        'commune_id',
        'government_code'
    ];
}
