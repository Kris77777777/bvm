<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class StationType extends Model
{
    protected $fillable=['name','noted'];
    protected $table='station_type';
}
