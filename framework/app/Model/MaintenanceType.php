<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MaintenanceType extends Model
{

    protected $fillable = [
        'name', 'icon', 'description'
    ];
    public function maintenances()
    {
        return $this->belongsToMany(Maintenance::class, 'selected_maintenance_type');
    }

}
