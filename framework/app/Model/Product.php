<?php

namespace App\Model;

use App\Http\Traits\Api\ProductTrait;
use App\Http\Traits\ModelHelperTrait;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use ProductTrait, ModelHelperTrait;
    
    protected  $dates=['deleted_at'];

    protected $fillable = [
        'name', 'code', 'description','name_kh', 'code_kh', 'description_kh','status','image', 'qty', 'reserve_qty'
    ];

    public function inventory_trackings()
    {
        return $this->hasMany(ProductInventoryTracking::class);
    }
}
