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
        'booked_qty',
        'mission_qty',
        'total_booked_qty',
        'price',
        'created_by',
		'updated_by',
		'approved_by',
    ];

    /*
    |--------------------------------------------------------------------------
    | Boot
    |--------------------------------------------------------------------------
    */

    public static function boot()
    {
        parent::boot();

        static::updating(function ($table) {
            $table->updated_by = auth()->user()->id ?? null;
        });

        static::creating(function ($table) {
            $table->created_by = auth()->user()->id ?? null;
        });
	}

    /*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
    */

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * ================= Relationships ============
     */

    public function inventory_trackings()
    {
        return $this->hasMany(ProductInventoryTracking::class);
    }

    public function reserve_stock_histories()
    {
        return $this->hasMany(ReserveStockHistory::class, 'product_id', 'id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by', 'id');
    }

    /**
     * ================= Static Function ============
     */

     /**
      * Get production inventory information function
      *
      * @return array
      */
    public static function getProductInventory()
    {
        return self::with('inventory_trackings')
                    ->get()
                    ->map(function($product) {
                        return (object) [
                            'id' => $product->id,
                            'name' => $product->name,
                            'physical_qty' => $product->qty ?? 0,
                            'booked_qty' => $product->booked_qty ?? 0,
                            'total_booked_qty' => $product->total_booked_qty ?? 0,
                            'reserved_qty' => $product->reserved_qty ?? 0,
                            'mission_qty' => $product->mission_qty ?? 0,
                            'adjustment_qty' => $product->inventory_trackings()->where('status', 'pending')->get()->sum('qty') ?? 0,
                            'image' => $product->image ?? '',
                            // 'available_qty' => (int) $product->qty - ($product->total_booked_qty + $product->reserved_qty + $product->mission_qty) ?? 0,
                            // 'name_with_amount' => $product->name. ' ('. ($product->qty - ($product->total_booked_qty + $product->reserved_qty + $product->mission_qty) ?? 0) .')'
                            'available_qty' => (int) $product->qty - $product->booked_qty ?? 0,
                            'name_with_amount' => $product->name. ' ('. ($product->qty ?? 0) .')'
                        ];                       
                    });
    }
}
