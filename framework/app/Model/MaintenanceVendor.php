<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MaintenanceVendor extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'vendor_id', 'amount', 'note', 'status', 'maintenance_id'
    ];

    public function maintenance_vendor_files()
    {
        return $this->hasMany(MaintenanceVendorFile::class);
    }

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }

    public function maintenance_types()
    {
        return $this->belongsToMany(MaintenanceType::class, 'maintenance_vendor_types');
    }
}
