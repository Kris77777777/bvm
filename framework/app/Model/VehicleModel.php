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
		'brand',
		'code',
		'vehicle_type',
		'model',
		'vehicle_made_year',
		'vehicle_registration_id',
		'frame_number',
		'engine_number',
		'vehicle_weight',
		'gross_weight',
		'inspection_date',
		'inspection_expiry_date',
		'plate_number',
		'maximum_delivery_distance',
		'transportation_date',
		'transportation_expiry_date',
		'road_tax_payment_date',
		'fuel_transport_vehicle_id',
		'fuel_vehicle_transport_issue_date',
		'pump_built_in',
		'service_status',
		'fuel_consumption_rate',
		'mileage',
		'insurance_policy_issue_date',
		'schedule_inspection_interval',
		'next_schedule_inspection_mile',
		'semitrailer_model',
		'semitrailer_brand',
		'semitrailer_plate_number',
		'semitrailer_made_year',
		'semitrailer_calibration_date',
		'semitrailer_calibration_expiry_date',
		'semitrailer_vin',
		'image',
		'is_approve',
		'travel_status',
		'created_by',
		'updated_by',
		'approved_by',
	]; 

	protected $casts = [
		'is_approve' => 'boolean',
		'status' => 'boolean'
	];
	
	/*
    |--------------------------------------------------------------------------
    | Events
    |--------------------------------------------------------------------------
    */

    public static function boot()
    {
        parent::boot();

        static::updating(function ($table) {
            $table->updated_by = auth()->user()->id ?? null;
        });

        static::creating(function ($table) {
            $table->created_by = auth()->user()->id ?? null;
        });
    }

	/*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
    */
	
    public function scopeApproved($q)
    {
        return $q->where('is_approve', true);
	}

	public function scopeAvailableDelivery($query, $exceptId = 0)
    {
		$vehicleNotAvailableDelivery = $this->whereHas('deliveries', function($query) use($exceptId){
			$query->whereNotIn('status', ['completed', 'canceled'])
				->where('vehicle_id', '!=', $exceptId);
		})->pluck('id');
        
		return $query->whereNotIn('id', $vehicleNotAvailableDelivery);
	}	

	public function scopeNotUnderMaintenance($q, $exceptId = 0)
    {	
        return $q->whereNotIn('id', $this->getVehicleUnderMaintenanceId($exceptId));
	}

	private function getVehicleUnderMaintenanceId($exceptId = 0) {
		$vehiclesUnderMaintenance = $this->whereHas("maintenance", function($query){
			$query->where('status', 'approved')
				->where('state_id', 1); // 1: vehicle under maintenance
		})->pluck('id');
		$removeAtIndex =  $vehiclesUnderMaintenance->search($exceptId);
		if (gettype($removeAtIndex) == "boolean") {
			$removeAtIndex = -1;
		}
		$vehiclesUnderMaintenance->forget($removeAtIndex);

		return $vehiclesUnderMaintenance;
	}

	public function scopePending($q)
    {
        return $q->where('is_approve', false);
	}

	public function scopeReturning($q)
    {
        return $q->where('travel_status', 'return');
	}

	/*
    |--------------------------------------------------------------------------
    | Accessor & Mutator
    |--------------------------------------------------------------------------
	*/
	protected function getMetaKeyName() {
		return 'vehicle_id'; // The parent foreign key
	}

	protected function getStatusAttribute() {
		$booked_count = $this->compartments()->where('is_booked', true)->count();

		return $booked_count > 0 ? true : false;
	}

    public function getVehicleModelAttribute()
    {
        return $this->plate_number ." (". $this->compartments->sum('amount').")";
    }
	
    public function getVehicleCompartmentAttribute()
    {
        return $this->model ." (". $this->compartments->sum('amount').")";
    }

    public function getIsUnderMaintenanceAttribute()
    {
        $hasUnderMaintenance = $this
			->maintenances()
			->where('state_id', 1)
			->count();

		if ($hasUnderMaintenance) {
			return true;
		}

		return false;
    }	
	
	/*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
	*/
	
	public function creator()
    {
        return $this->belongsTo(User::class, 'created_by')->withTrashed();
    }

	public function approver(){
        return $this->belongsTo(User::class, 'approved_by')->withTrashed();
    }

	function driver() {
		return $this->hasOne(Driver::class, "vehicle_id", "id");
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

    public function deliveries()
    {
        return $this->hasMany(Delivery::class, 'vehicle_id');
    }	

    function vehicle_inspections()
    {
        return $this->hasMany(VehicleInspection::class, 'vehicle_id');
    }

    function daily_inspections()
    {
        return $this->hasMany(DailyInspection::class, 'vehicle_id');
	}
	
	public function images()
    {
        return $this->morphMany(Media::class, 'media', 'mediable_type', 'mediable_id')->where('file_type', 'image');
    }

    public function documents()
    {
        return $this->morphMany(Media::class, 'media', 'mediable_type', 'mediable_id')->where('file_type', 'file');
	}
	
	public function maintenance()
    {
        return $this->hasOne(Maintenance::class, 'vehicle_id');
    }

	public function maintenances()
    {
        return $this->hasMany(Maintenance::class, 'vehicle_id');
    }
}
