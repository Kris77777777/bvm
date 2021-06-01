<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProductInventoryTracking extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'product_id', 
        'stock_adjustment_type_id',
        'is_can_confirm', 
        'status', 
        'qty', 
        'note', 
        'created_by', 
        'able_id', 
        'able_type', 
        'actual_stock', 
        'physical_stock'
    ];

    public function created_user()
    {
        return $this->belongsTo(User::class, 'created_by')->withTrashed();
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function productTrackable()
    {
        // return $this->morphTo();
        return $this->morphTo(__FUNCTION__, 'able_type', 'able_id');
    }

    public function stock_adjustment_type()
    {
        return $this->belongsTo(StockAdjustmentType::class, 'stock_adjustment_type_id');
    }
}
