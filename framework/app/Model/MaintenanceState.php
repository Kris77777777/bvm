<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class MaintenanceState extends Model
{
    protected $fillable = [
        'name',
        'slug'
    ];

    public $timestamps = false;
}
