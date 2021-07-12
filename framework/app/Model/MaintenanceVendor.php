<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MaintenanceVendor extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'vendor_id', 
        'maintenance_id',
        'note', 
        'unit_cost', 
        'number_of_unit',
        'total_amount',
        'reference' 
    ];

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }
}
