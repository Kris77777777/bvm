<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class DriverLogsModel extends Model {

	protected $table = 'driver_logs';
	protected $fillable = [
		'driver_id', 
		'vehicle_id', 
		'date',
		'from_type_id',
		'from_type',
		'description'
	];

	function vehicle() {
		return $this->hasOne(VehicleModel::class, "id", "vehicle_id")->withTrashed();
	}

	function driver() {
		return $this->hasOne(Driver::class, "id", "driver_id")->withTrashed();
	}
}
