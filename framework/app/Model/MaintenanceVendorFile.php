<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MaintenanceVendorFile extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'maintenance_vendor_id', 'url', 'file_name'
    ];

    public function getUrlAttribute($value)
    {
        return asset('uploads/' . $value);
    }
}
