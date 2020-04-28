<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProductInventoryTracking extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'product_id', 'is_can_confirm', 'status', 'qty', 'note', 'created_by', 'able_id', 'able_type'
    ];

    public function created_user()
    {
        return $this->belongsTo(User::class, 'created_by')->withTrashed();
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
