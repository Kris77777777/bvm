<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Maintenance extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'vehicle_id', 'km_reading', 'request_date', 'truck_broken_date', 'full_payment_date', 'completed_date', 'status', 'note'
    ];

    public function vehicle()
    {
        return $this->belongsTo(VehicleModel::class);
    }

    public function maintenance_vendors()
    {
        return $this->hasMany(MaintenanceVendor::class);
    }
    public function maintenance_types()
    {
        return $this->belongsToMany(MaintenanceType::class, 'selected_maintenance_type');
    }
}
