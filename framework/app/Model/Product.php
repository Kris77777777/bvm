<?php

namespace App\Model;

use App\Http\Traits\Api\ProductTrait;
use App\Http\Traits\ModelHelperTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use ProductTrait,
        ModelHelperTrait,
        SoftDeletes;
    
    protected $fillable = [
        'name', 'code', 'description','name_kh','status','image', 'qty', 'reserve_qty','price'
    ];

    public function inventory_trackings()
    {
        return $this->hasMany(ProductInventoryTracking::class);
    }

    function getImageAttribute($value)
    {
        return url('/uploads') . '/' . $value;
    }
}
