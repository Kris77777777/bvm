<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class SelectedMaintenanceType extends Model
{
    public $timestamps = false;

    protected $fillable=['maintenance_id','maintenance_type_id'];

    protected $table='selected_maintenance_type';
}
