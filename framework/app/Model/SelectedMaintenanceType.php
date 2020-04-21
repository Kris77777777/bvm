<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class SelectedMaintenanceType extends Model
{
    protected $fillable=['maintenance_id','maintenance_type_id'];
    protected $table='selected_maintenance_type';
}
