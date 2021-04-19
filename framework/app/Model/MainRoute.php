<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class MainRoute extends Model
{
    protected $fillable = [
        'name'
    ];

    public $timestamps = false;
}
