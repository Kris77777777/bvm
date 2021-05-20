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
        'available_qty',
        'price'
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
            $table->status = 'pending';
        });

        static::creating(function ($table) {
            $table->status = 'pending';
        });

    }
    /**
     * ================= Accessor & Mutator ============
     */

    // public function setAvailableQtyAttribute($value)
    // {
    //     $this->attributes['first_name'] = strtolower($value);
    // }

    /**
     * ================= Relationships ============
     */

    public function inventory_trackings()
    {
        return $this->hasMany(ProductInventoryTracking::class);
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
                            'reserved_qty' => $product->reserved_qty ?? 0,
                            'available_qty' => $product->available_qty ?? 0,
                            'adjustment_qty' => $product->inventory_trackings()->where('status', 'pending')->get()->sum('qty') ?? 0,
                            'image' => $product->image ?? ''
                        ];                       
                    });
    }
}
