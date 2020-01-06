<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected  $dates=['deleted_at'];
    protected $fillable = [
        'name', 'code', 'description','status','image'
    ];
}
