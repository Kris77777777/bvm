<?php

namespace App\Http\Controllers;
use DB;
use Auth;
use Input;
use Redirect;
// use App\Model\AcquisitionModel;
use App\Model\User;
use App\Core\DateLib;
use App\Model\Driver;
// use App\Model\InsuranceModel;
use App\Core\MediaLib;
use App\Model\FuelModel;
use App\Model\Compartment;
use App\Model\VehicleModel;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Model\DriverLogsModel;
use App\Model\NotificationUser;
use App\Model\VehicleTypeModel;
use League\Flysystem\Exception;
use App\Model\VehicleGroupModel;
use App\Model\DriverVehicleModel;
use App\Model\VehicleReviewModel;
use App\Model\ServiceReminderModel;
use App\Http\Requests\VehicleRequest;
use App\Http\Requests\InsuranceRequest;
use Illuminate\Support\Facades\Validator;
use App\Http\Requests\VehiclReviewRequest;
use App\Http\Requests\Vehicle\StoreVehicleRequest;

class VehiclesController extends Controller {

    public function index()
    {
        $only_columns = ['type.displayname','make','model','brand','license_plate'];

        $order = in_array(request('order'), $only_columns) ? request('order') : 'created_at';

        $type = request()->type;
		$total_load = request()->total_load;
		$plate_number = request()->plate_number;
		$brand = request()->brand;
		$status = filled(request()->status) ? request()->status == 'approved' ? true : false : '';
		$pump_built_in = filled(request()->pump_built_in) ? request()->pump_built_in == 'yes' ? true : false : '';

        $sort=request()->get('sort');

        $q = VehicleModel::with('compartments')->where('deleted_at', null)
            ->when(filled($plate_number), function ($q) use ($plate_number){
                $q->where('plate_number', 'LIKE', '%' . $plate_number . '%');
			})
			->when(filled($type), function ($q) use ($type){
                $q->where('vehicle_type', $type);
			})
			->when(filled($brand), function ($q) use ($brand){
                $q->where('brand', 'LIKE', '%' . $brand . '%');
			})
			->when(filled($pump_built_in), function ($q) use ($pump_built_in){
                $q->where('pump_built_in', $pump_built_in);
			})
			->when(filled($status), function ($q) use ($status){
                $q->where('is_approve', $status);
			})
			->when(filled($total_load), function ($q) use ($total_load){
				$q->whereHas('compartments', function($q) use ($total_load){
					$q->where('amount', $total_load);
				});
			})
			->orderBy($order, request('sort') ?? 'desc');

        $index['data']= $q->paginate(request('limit') ?? 15)
            ->appends([
				'model' => request('model'),
				'type' => request('type'),
				'brand' => request('brand'),
				'approved_by' => request('approved_by'),
                'sort' => request('sort'),
                'order' => request('order'),
            ]);
        ;
		$users = User::get();

		return view("vehicles.index", $index, compact('users'));
	}

	public function driver_logs() {
         $only_columns = ['vehicles.license_plate','drivers.name'];

        $order = in_array(request('order'), $only_columns) ? request('order') : 'driver_logs.created_at';
        $data=DriverLogsModel::select('*', 'driver_logs.id as id')
            ->join('vehicles', 'vehicles.id', 'driver_logs.vehicle_id')
            ->join('drivers', 'drivers.id', 'driver_logs.driver_id')
            ->with('vehicle','driver')
            ->when(filled(request('search')), function ($q) {
                $q->whereHas('vehicle', function ($query) {

                    $query->where('license_plate','LIKE', '%' . request()->get('search') . '%');

                });
            })
            ->orderBy($order, request('sort') ?? 'desc')
            ->paginate(15)
            ->appends([
                'search' => request('search'),
                'sort' => request('sort'),
                'order' => request('order'),
            ]);

		return view('vehicles.driver_logs', compact('data'));
	}

	public function create()
    {
		$index['groups'] = VehicleGroupModel::all();
		$index['types'] = VehicleTypeModel::where('isenable','1')->get();

		return view("vehicles.create", $index);
	}

	public function destroy(Request $request)
    {
		VehicleModel::find($request->get('id'))->income()->delete();
		VehicleModel::find($request->get('id'))->expense()->delete();
		VehicleModel::find($request->get('id'))->delete();

		ServiceReminderModel::where('vehicle_id', $request->get('id'))->delete();
		FuelModel::where('vehicle_id', $request->get('id'))->delete();

		return redirect()->route('vehicles.index')->with('success', 'This Vehicle has been Deleted.');;
	}

	public function edit($id)
    {
		$assigned = DriverVehicleModel::get();
		$did[] = 0;

		foreach ($assigned as $d)
		{
			$did[] = $d->driver_id;
		}

		$data = DriverVehicleModel::where('vehicle_id', $id)->first();
        if ($data != null)
        {
			$except = array_diff($did, array($data->driver_id));
		} else { $except = $did;}

		$drivers=Driver::whereNotIn('id',$except)->get();
        $groups = VehicleGroupModel::all();
		$vehicle = VehicleModel::where('id', $id)->get()->first();
        $udfs = unserialize($vehicle->getMeta('udf'));
        $vehicle->total_capactity = $vehicle->compartments()->sum('amount') ?? 0;

		$types = VehicleTypeModel::all();
        $compartments=VehicleModel::where('id',$id)->with('compartments')->first();

        NotificationUser::where('user_id', auth()->user()->id)
                        ->where('user_type', User::class)
                        ->where(function ($q) {
                            $q->where('read', 0)
                                ->orWhereNull('read');
                        })
                        ->whereHas('notification', function ($q) use ($vehicle) {
                            $q->whereIn('type', ['renew_vehicle_insurance', 'renew_vehicle_licence', 'renew_vehicle_register'])
                                ->where('type_id', $vehicle->id);
                        })
						->update(['read' => 1]);
						
		$vehicle['is_pdf'] = false;
		$vehicle->image = asset($vehicle->image);
		$vehicle->vehicle_reference = asset($vehicle->vehicle_reference);
		$ext = pathinfo($vehicle->vehicle_reference, PATHINFO_EXTENSION);
		if($ext == 'pdf') {
			$vehicle['is_pdf'] = true;
		}

        return view("vehicles.edit", compact('vehicle', 'groups', 'drivers', 'udfs', 'types','compartments'));
	}

	private function upload_file($file, $field, $id)
    {
		$destinationPath = './uploads'; // upload path
		$extension = $file->getClientOriginalExtension();
		$fileName1 = Str::uuid() . '.' . $extension;

		$file->move($destinationPath, $fileName1);

		$x = VehicleModel::find($id)->update([$field => $fileName1]);

	}

	private function upload_doc($file, $field, $id)
    {
		$destinationPath = './uploads'; // upload path
		$extension = $file->getClientOriginalExtension();
		$fileName1 = Str::uuid() . '.' . $extension;

		$file->move($destinationPath, $fileName1);
		$vehicle = VehicleModel::find($id);
		$vehicle->setMeta([$field => $fileName1]);
		$vehicle->save();

	}

	public function update(StoreVehicleRequest $request, $id)
    {
        try {
			$vehicle = VehicleModel::find($id);

			if(!$vehicle) {
				return $this->showNotFound();
			}
			
            $vehicle->update([
                'brand' => $request->brand,
                'vehicle_type' => $request->vehicle_type,
                'model' => $request->model,
                'vehicle_made_year' => $request->vehicle_made_year ?? null,
                'vehicle_registration_id' => $request->vehicle_registration_id ?? null,
                'frame_number' => $request->frame_number ?? null,
                'engine_number' => $request->engine_number ?? null,
                'vehicle_weight' => $request->vehicle_weight ?? null,
                'gross_weight' => $request->gross_weight ?? null,
                'inspection_date' => checkValidDate($request->inspection_date) ? DateLib::convertDateFromString($request->inspection_date) : '',
                'inspection_expiry_date' => checkValidDate($request->inspection_expiry_date) ? DateLib::convertDateFromString($request->inspection_expiry_date) : '',
                'plate_number' => $request->plate_number ?? null,
                'maximum_delivery_distance' => $request->maximum_delivery_distance ?? null,
                'transportation_date' => checkValidDate($request->transportation_date) ? DateLib::convertDateFromString($request->transportation_date) : '',
                'transportation_expiry_date' => checkValidDate($request->transportation_expiry_date) ? DateLib::convertDateFromString($request->transportation_expiry_date) : '',
                'road_tax_payment_date' => $request->road_tax_payment_date ?? null,
                'fuel_transport_vehicle_id' => $request->fuel_transport_vehicle_id ?? null,
                'fuel_vehicle_transport_issue_date' => $request->fuel_vehicle_transport_issue_date ?? null,
                'pump_built_in' => $request->pump_built_in ?? true,
                'service_status' => $request->service_status ?? null,
                'fuel_consumption_rate' => $request->fuel_consumption_rate ?? null,
                'mileage' => $request->mileage ?? 0,
                'insurance_policy_issue_date' => $request->insurance_policy_issue_date ?? null,
                'schedule_inspection_interval' => $request->schedule_inspection_interval ?? null,
                'next_schedule_inspection_mile' => $request->next_schedule_inspection_mile ?? null,
                'semitrailer_model' => $request->semitrailer_model ?? null,
                'semitrailer_brand' => $request->semitrailer_brand ?? null,
                'semitrailer_plate_number' => $request->semitrailer_plate_number ?? null,
                'semitrailer_made_year' => $request->semitrailer_made_year ?? null,
                'semitrailer_calibration_date' => checkValidDate($request->semitrailer_calibration_date) ? DateLib::convertDateFromString($request->semitrailer_calibration_date) : '',
                'semitrailer_calibration_expiry_date' => checkValidDate($request->semitrailer_calibration_expiry_date) ? DateLib::convertDateFromString($request->semitrailer_calibration_expiry_date) : '',
                'semitrailer_vin' => $request->semitrailer_vin ?? null,
                'is_approve' => false
			]);
			
			if(filled($request->image)) {
				$vehicle->update([
					'image' => MediaLib::generateImageBase64($request->image)
				]);
			}

            if(filled($request->vehicle_reference)) {
				$vehicle->update([
					'vehicle_reference' => generateReference($request->vehicle_reference)
				]);
			}

            return $this->ok($vehicle);
        } catch (Exception $e) {
            report($e);
            return $this->fail($e->getMessage(), 500);
        }
	}

    public function approve(Request $request, $id)
    {
        try {
            DB::beginTransaction();

            $data = VehicleModel::findOrFail($id);
			
            $data->update($request->only('is_approve') + [
				'approved_by' => auth()->user()->id
			]);

            DB::commit();
            return redirect()->route('vehicles.index')->with('success', 'This Vehicle has been Approved.');
        } catch (\Exception $e) {
            return self::fail($e->getMessage(), 500);
        }
    }
    
	public function store(StoreVehicleRequest $request)
    {
        try { 
			DB::beginTransaction();
            $vehicle = VehicleModel::create([
                'brand' => $request->brand,
                'vehicle_type' => $request->vehicle_type,
                'model' => $request->model,
                'vehicle_made_year' => $request->vehicle_made_year ?? null,
                'vehicle_registration_id' => $request->vehicle_registration_id ?? null,
                'frame_number' => $request->frame_number ?? null,
                'engine_number' => $request->engine_number ?? null,
                'vehicle_weight' => $request->vehicle_weight ?? null,
                'gross_weight' => $request->gross_weight ?? null,
                'inspection_date' => checkValidDate($request->inspection_date) ? DateLib::convertDateFromString($request->inspection_date) : '',
                'inspection_expiry_date' => checkValidDate($request->inspection_expiry_date) ? DateLib::convertDateFromString($request->inspection_expiry_date) : '',
                'plate_number' => $request->plate_number ?? null,
                'maximum_delivery_distance' => $request->maximum_delivery_distance ?? null,
                'transportation_date' => checkValidDate($request->transportation_date) ? DateLib::convertDateFromString($request->transportation_date) : '',
                'transportation_expiry_date' => checkValidDate($request->transportation_expiry_date) ? DateLib::convertDateFromString($request->transportation_expiry_date) : '',
                'road_tax_payment_date' => $request->road_tax_payment_date ?? null,
                'fuel_transport_vehicle_id' => $request->fuel_transport_vehicle_id ?? null,
                'fuel_vehicle_transport_issue_date' => $request->fuel_vehicle_transport_issue_date ?? null,
                'pump_built_in' => $request->pump_built_in ?? true,
                'service_status' => $request->service_status ?? null,
                'fuel_consumption_rate' => $request->fuel_consumption_rate ?? null,
                'mileage' => $request->mileage ?? 0,
                'insurance_policy_issue_date' => $request->insurance_policy_issue_date ?? null,
                'schedule_inspection_interval' => $request->schedule_inspection_interval ?? null,
                'next_schedule_inspection_mile' => $request->next_schedule_inspection_mile ?? null,
                'semitrailer_model' => $request->semitrailer_model ?? null,
                'semitrailer_brand' => $request->semitrailer_brand ?? null,
                'semitrailer_plate_number' => $request->semitrailer_plate_number ?? null,
                'semitrailer_made_year' => $request->semitrailer_made_year ?? null,
                'semitrailer_calibration_date' => checkValidDate($request->semitrailer_calibration_date) ? DateLib::convertDateFromString($request->semitrailer_calibration_date) : '',
                'semitrailer_calibration_expiry_date' => checkValidDate($request->semitrailer_calibration_expiry_date) ? DateLib::convertDateFromString($request->semitrailer_calibration_expiry_date) : '',
                'semitrailer_vin' => $request->semitrailer_vin ?? null,
                "image" => $request->image ? MediaLib::generateImageBase64($request->image) : null
            ]);

            if(filled($request->vehicle_reference)) {
				$vehicle->update([
					'vehicle_reference' => generateReference($request->vehicle_reference)
				]);
			}

            DB::commit();

            return $this->ok($vehicle);
        } catch (Exception $e) {
			return self::fail($e->getMessage(), 500);
        }
	}

	public function arriveInParking(Request $request, $id)
    {
        try {
            DB::beginTransaction();

			$data = VehicleModel::find($id);
			if(!$data) {
				return $this->showNotFound();
			}
			
            $data->update($request->only('travel_status'));

			DB::commit();
			
            return redirect()->route('vehicles.index')->with('success', 'This Vehicle has been arrived in parking.');
        } catch (\Exception $e) {
            return self::fail($e->getMessage(), 500);
        }
    }

	public function compartment($id)
    {
	    $vehicleIds=VehicleModel::where('id',$id)->first();

	    return view('vehicles.compartment',compact('vehicleIds'));
    }

    public function storeCompartment(Request $request)
    {
        $request->validate([
            'name'=>'required',
            'vehicle_id'=>'required',
            'capacity'=>'required'
        ]);
	    try{
			if(!VehicleModel::where('id', $request->vehicle_id)->first()) {
				return $this->showNotFound();
			}

            $compartment = Compartment::create([
				'name' => $request->name,
				'vehicle_id' => $request->vehicle_id,
				'amount' => $request->capacity,
                'description' => $request->description,
			]);

			return $this->ok($compartment);
	    }catch (Exception $e){
			report($e);
			return $this->fail($e->getMessage(), 500);
        }
	}
	
	public function createCompartment()
	{
		return view('vehicles.create_compartment');
	}

	public function editCompartment($vehicle_id, $id)
	{
		$compartment = Compartment::where('id',$id)->first();
		if(!$compartment) {
            return $this->showNotFound();
		}

	    return view('vehicles.edit_compartment',compact('compartment'));
    }

	public function updateCompartment($vehicle_id, $id, Request $request)
	{
	    try {
            DB::BeginTransaction();
			$compartment = Compartment::where('vehicle_id', $vehicle_id)->find($id);

			if(!$compartment) {
				return $this->showNotFound();
			}

            $compartment->update([
				'name' => $request->name,
				'amount' => $request->capacity,
                'description' => $request->description,
                'status' => 'pending'
			]);
			DB::commit();
			
            return $this->ok($compartment);
        } catch (Exception $e) {
            DB::rollback();
			return $this->fail($e->getMessage(), 500);
        }
	}

    public function destroyCompartment(Request $request, $vehicle_id, $id)
    {
        try {
            DB::BeginTransaction();

            $compartment = Compartment::whereStatus('pending')->find($id);

            if(!$compartment)
            {
                return $this->showNotFound();
            }

            $compartment->delete();

            DB::commit();

            return redirect('/vehicles/'.$vehicle_id.'/edit#compartment')->with(['success' => 'Compartment has been deleted.']);
        } catch (Exception $e) {
            DB::rollback();
            return redirect()->back()->withInput()->with(['error' => $e->getMessage()]);
        }
    }

    public function approveCompartment(Request $request, $vehicle_id, $id){
        try {
            DB::BeginTransaction();

            $compartment = Compartment::whereStatus('pending')->find($id);

            if(!$compartment)
            {
                return $this->showNotFound();
            }

            $compartment->update([
                'status' => 'approved',
                'approved_by' => auth()->user()->id
            ]);

            DB::commit();

            return redirect('/vehicles/'.$vehicle_id.'/edit#compartment')->with(['success' => 'Compartment has been approved.']);
        } catch (Exception $e) {
            DB::rollback();
            return redirect()->back()->withInput()->with(['error' => $e->getMessage()]);
        }
    }
}