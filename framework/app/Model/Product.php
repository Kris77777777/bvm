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
        'name', 
        'description',
        'status',
        'image', 
        'qty', 
        'reserved_qty',
        'price'
    ];

    public function inventory_trackings()
    {
        return $this->hasMany(ProductInventoryTracking::class);
    }
}
