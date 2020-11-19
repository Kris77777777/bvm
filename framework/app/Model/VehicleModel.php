<?php

namespace App\Model;

use App\Http\Traits\Api\VehicleTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Kodeine\Metable\Metable;

class VehicleModel extends Model
{
	use Metable;
	use SoftDeletes;
	use VehicleTrait;
	protected $dates = ['deleted_at'];
	protected $table = "vehicles";
	protected $metaTable = 'vehicles_meta'; //optional.
	protected $fillable = [
		'make', 
		'model',
		'model_kh',
		'brand_kh', 
		'type', 
		'year', 
		'engine_type', 
		'horse_power', 
		'brand', 
		'vin', 
		'license_plate', 
		'mileage', 
		'int_mileage', 
		'in_service', 
		'user_id', 
		'insurance_number', 
		'documents', 
		'vehicle_image', 
		'exp_date', 
		'reg_exp_date', 
		'lic_exp_date', 
		'group_id', 
		'type_id',
		'maximum_delivery_distance',
		'fuel_consumption',
		'pump_built_in',
		'pump_consumption',
		// 'fuel_for_mission'
		'is_approve',
		'approved_by',
	];
	
    public function scopeApproved($q)
    {
        return $q->where('is_approve', 1);
	}
	
	public function approver(){
        return $this->belongsTo(User::class, 'approved_by')->withTrashed();
    }

	protected function getMetaKeyName() {
		return 'vehicle_id'; // The parent foreign key
	}

	function driver() {
		return $this->hasOne("App\Model\DriverVehicleModel", "vehicle_id", "id");
	}

	function income() {
		return $this->hasMany("App\Model\IncomeModel", "vehicle_id", "id")->withTrashed();
	}
	function expense() {
		return $this->hasMany("App\Model\Expense", "vehicle_id", "id")->withTrashed();
	}

	function insurance() {
		return $this->hasOne("App\Model\InsuranceModel", "vehicle_id", "id")->withTrashed();
	}

	function acq() {
		return $this->hasMany("App\Model\AcquisitionModel", "vehicle_id", "id");
	}

	function group() {
		return $this->hasOne("App\Model\VehicleGroupModel", "id", "group_id")->withTrashed();
	}

	public function reviews() {
		return $this->hasMany('App\Model\VehicleReviewModel', 'vehicle_id', 'id')->withTrashed();
	}

	function types() {
		return $this->hasOne("App\Model\VehicleTypeModel", "id", "type_id")->withTrashed();
	}

	function compartments()
    {
        return $this->hasMany(Compartment::class, 'vehicle_id');
    }

    public function current_delivery()
    {
        return $this->hasOne(Delivery::class, 'vehicle_id')->whereIn('status', ['start_delivery'])->orderBy('delivery_date', 'desc');
    }

    function vehicle_inspections()
    {
        return $this->hasMany(VehicleInspection::class, 'vehicle_id');
    }

    function daily_inspections()
    {
        return $this->hasMany(DailyInspection::class, 'vehicle_id');
    }

}
