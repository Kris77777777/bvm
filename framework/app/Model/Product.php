<?php

namespace App\Model;

use App\Http\Traits\Api\ProductTrait;
use App\Http\Traits\ModelHelperTrait;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected  $dates=['deleted_at'];
    use ProductTrait, ModelHelperTrait;

    protected $fillable = [
        'name', 'code', 'description','status','image'
    ];
}
