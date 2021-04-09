<?php

namespace App\Http\Controllers;
use DB;
use Auth;
use Input;
use Redirect;
// use App\Model\AcquisitionModel;
use App\Model\User;
use App\Model\Driver;
use App\Core\MediaLib;
// use App\Model\InsuranceModel;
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
		$approved_by = request()->approved_by;
		$model = request()->model;
		$brand = request()->brand;

        $sort=request()->get('sort');

        $q = VehicleModel::with('compartments')->where('deleted_at', null)
            ->when(filled($model), function ($q) use ($model){
                $q->where('model', 'LIKE', '%' . $model . '%');
			})
			->when(filled($type), function ($q) use ($type){
                $q->where('vehicle_type', $type);
			})
			->when(filled($brand), function ($q) use ($brand){
                $q->where('brand', 'LIKE', '%' . $brand . '%');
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
//        $data = DriverLogsModel::paginate(request('limit') ?? 15);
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
//		VehicleReviewModel::where('vehicle_id', $request->get('id'))->delete();

		ServiceReminderModel::where('vehicle_id', $request->get('id'))->delete();
		FuelModel::where('vehicle_id', $request->get('id'))->delete();

		return redirect()->route('vehicles.index')->with('success', 'This Vehicle has Deleted Successfully!');;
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
		// $except = array_diff($did, array($data->driver_id));

        if ($data != null)
        {
			$except = array_diff($did, array($data->driver_id));
		} else { $except = $did;}

		//$drivers = User::whereUser_type("D")->whereNotIn('id', $except)->get();
		$drivers=Driver::whereNotIn('id',$except)->get();
        $groups = VehicleGroupModel::all();
		$vehicle = VehicleModel::where('id', $id)->get()->first();
		$udfs = unserialize($vehicle->getMeta('udf'));
		// dd($udfs);
		// foreach ($udfs as $key => $value) {
		// 	# code...
		// 	echo $key . " - " . $value . "<br>";
		// }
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
				return $this->fail(
					__('validation.validate.not_found', [
						'attribute' => 'vehicle'
					])
				);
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
                'inspection_date' => formatDateBack($request->inspection_date) ?? null,
                'inspection_expiry_date' => formatDateBack($request->inspection_expiry_date) ?? null,
                'plate_number' => $request->plate_number ?? null,
                'maximum_delivery_distance' => $request->maximum_delivery_distance ?? null,
                'transportation_date' => formatDateBack($request->transportation_date) ?? null,
                'transportation_expiry_date' => formatDateBack($request->transportation_expiry_date) ?? null,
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
                'semitrailer_calibration_date' => $request->semitrailer_calibration_date ?? null,
                'semitrailer_vin' => $request->semitrailer_vin ?? null,
			]);
			
			if(filled($request->image)) {
				$vehicle->update([
					'image' => MediaLib::generateImageBase64($request->image)
				]);
			}

            if(filled($request->vehicle_reference)) {
				$vehicle_reference = '';
				if(explode('/', $request->vehicle_reference)[0] == 'data:image') {
					$vehicle_reference = MediaLib::generateImageBase64($request->vehicle_reference);
				}else {
					$vehicle_reference = MediaLib::generateFileBase64($request->vehicle_reference, 'pdf');
				}
	
				$vehicle->update([
					'vehicle_reference' => $vehicle_reference
				]);
			}

            return $this->ok($vehicle);
        } catch (Exception $e) {
            report($e);
            return $this->fail($e->getMessage(), 500);
        }

//		return Redirect::route("vehicles.index");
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
            return redirect()->route('vehicles.index')->with('success', 'This Vehicle has Approved!');
        } catch (\Exception $e) {
            DB::rollBack();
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
                'inspection_date' => formatDateBack($request->inspection_date) ?? null,
                'inspection_expiry_date' => formatDateBack($request->inspection_expiry_date) ?? null,
                'plate_number' => $request->plate_number ?? null,
                'maximum_delivery_distance' => $request->maximum_delivery_distance ?? null,
                'transportation_date' => formatDateBack($request->transportation_date) ?? null,
                'transportation_expiry_date' => formatDateBack($request->transportation_expiry_date) ?? null,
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
                'semitrailer_calibration_date' => $request->semitrailer_calibration_date ?? null,
                'semitrailer_vin' => $request->semitrailer_vin ?? null,
                "image" => $request->image ? MediaLib::generateImageBase64($request->image) : null
            ]);

            if(filled($request->vehicle_reference)) {
				$vehicle_reference = '';
				if(explode('/', $request->vehicle_reference)[0] == 'data:image') {
					$vehicle_reference = MediaLib::generateImageBase64($request->vehicle_reference);
				}else {
					$vehicle_reference = MediaLib::generateFileBase64($request->vehicle_reference, 'pdf');
				}
	
				$vehicle->update([
					'vehicle_reference' => $vehicle_reference
				]);
			}

            DB::commit();

            return $this->ok($vehicle);
        } catch (Exception $e) {
            DB::rollBack();
            return $this->fail('Can not add vehicle', 200);
        }
	}

	public function store_insurance(InsuranceRequest $request)
    {
		$vehicle = VehicleModel::find($request->get('vehicle_id'));
		$vehicle->setMeta([
			'ins_number' => $request->get("insurance_number"),
			'ins_exp_date' => $request->get('exp_date'),
			// 'documents' => $request->get('documents'),
		]);

		$vehicle->save();

		if (Input::hasFile('documents') && Input::file('documents')->isValid())
		{
			$this->upload_doc(Input::file('documents'), 'documents', $vehicle->id);
		}

		return $vehicle;
		// return redirect('vehicles/' . $request->get('vehicle_id') . '/edit?tab=insurance');
	}

	public function view_event($id)
    {
		// $data['acq'] = AcquisitionModel::whereVehicle_id($id)->get();
		$data['vehicle'] = VehicleModel::where('id', $id)->get()->first();

		return view("vehicles.view_event", $data);
	}

	public function assign_driver(Request $request) {
		$records = User::meta()->where('users_meta.key', '=', 'vehicle_id')->where('users_meta.value', '=', $request->get('vehicle_id'))->get();
		// remove records of this vehicle which are assigned to other drivers
		foreach ($records as $record)
		{
			$record->vehicle_id = null;
			$record->save();
		}

		$vehicle = VehicleModel::find($request->get('vehicle_id'));
		$vehicle->driver_id = $request->get('driver_id');
		$vehicle->save();

		DriverVehicleModel::updateOrCreate(['vehicle_id' => $request->get('vehicle_id')], ['vehicle_id' => $request->get('vehicle_id'), 'driver_id' => $request->get('driver_id')]);

		$driver_log=DriverLogsModel::create(['driver_id' => $request->get('driver_id'), 'vehicle_id' => $request->get('vehicle_id'), 'date' => date('Y-m-d H:i:s')]);
		$driver = User::find($request->get('driver_id'));

		if ($driver != null)
		{
			$driver->vehicle_id = $request->get('vehicle_id');
			$driver->save();
		}

		return redirect('vehicles/' . $request->get('vehicle_id') . '/edit?tab=driver');
	}

	public function vehicle_review()
    {
		$data['vehicles'] = VehicleModel::get();

		return view('vehicles.vehicle_review', $data);
	}

	public function store_vehicle_review(VehiclReviewRequest $request)
    {
		// dd($request->all());
		$petrol_card = array('flag' => $request->get('petrol_card'), 'text' => $request->get('petrol_card_text'));
		$lights = array('flag' => $request->get('lights'), 'text' => $request->get('lights_text'));
		$invertor = array('flag' => $request->get('invertor'), 'text' => $request->get('invertor_text'));
		$car_mats = array('flag' => $request->get('car_mats'), 'text' => $request->get('car_mats_text'));
		$int_damage = array('flag' => $request->get('int_damage'), 'text' => $request->get('int_damage_text'));
		$int_lights = array('flag' => $request->get('int_lights'), 'text' => $request->get('int_lights_text'));
		$ext_car = array('flag' => $request->get('ext_car'), 'text' => $request->get('ext_car_text'));
		$tyre = array('flag' => $request->get('tyre'), 'text' => $request->get('tyre_text'));
		$ladder = array('flag' => $request->get('ladder'), 'text' => $request->get('ladder_text'));
		$leed = array('flag' => $request->get('leed'), 'text' => $request->get('leed_text'));
		$power_tool = array('flag' => $request->get('power_tool'), 'text' => $request->get('power_tool_text'));
		$ac = array('flag' => $request->get('ac'), 'text' => $request->get('ac_text'));
		$head_light = array('flag' => $request->get('head_light'), 'text' => $request->get('head_light_text'));
		$lock = array('flag' => $request->get('lock'), 'text' => $request->get('lock_text'));
		$windows = array('flag' => $request->get('windows'), 'text' => $request->get('windows_text'));
		$condition = array('flag' => $request->get('condition'), 'text' => $request->get('condition_text'));
		$oil_chk = array('flag' => $request->get('oil_chk'), 'text' => $request->get('oil_chk_text'));
		$suspension = array('flag' => $request->get('suspension'), 'text' => $request->get('suspension_text'));
		$tool_box = array('flag' => $request->get('tool_box'), 'text' => $request->get('tool_box_text'));
        $road_system = array('flag' => $request->get('road_system'), 'text' => $request->get('road_system_text'));
        $card = array('flag' => $request->get('card'), 'text' => $request->get('card_text'));
        $business_clearing = array('flag' => $request->get('business_clearing'), 'text' => $request->get('business_clearing_text'));
        $import_system = array('flag' => $request->get('import_system'), 'text' => $request->get('import_system_text'));
        $shipping_permit = array('flag' => $request->get('shipping_permit'), 'text' => $request->get('shipping_permit_text'));
        $water_tank = array('flag' => $request->get('water_tank'), 'text' => $request->get('water_tank_text'));
        $engine_oil = array('flag' => $request->get('engine_oil'), 'text' => $request->get('engine_oil_text'));
        $fuel_pump_system = array('flag' => $request->get('fuel_pump_system'), 'text' => $request->get('fuel_pump_system_text'));
        $engine_oil_drainage_system = array('flag' => $request->get('engine_oil_drainage_system'), 'text' => $request->get('engine_oil_drainage_system_text'));
        $engine_air_duct_system = array('flag' => $request->get('engine_air_duct_system'), 'text' => $request->get('engine_air_duct_system_text'));
        $dynamo= array('flag' => $request->get('dynamo'), 'text' => $request->get('dynamo_text'));
        $sewing= array('flag' => $request->get('sewing'), 'text' => $request->get('sewing_text'));
        $the_burner_had_problems= array('flag' => $request->get('the_burner_had_problems'), 'text' => $request->get('the_burner_had_problems_text'));
        $air= array('flag' => $request->get('air'), 'text' => $request->get('air_text'));
        $gearbox= array('flag' => $request->get('gearbox'), 'text' => $request->get('gearbox_text'));
        VehicleReviewModel::create([
			'user_id' => $request->get('user_id'),
			'vehicle_id' => $request->get('vehicle_id'),
			'reg_no' => $request->get('reg_no'),
			'kms_outgoing' => $request->get('kms_out'),
			'kms_incoming' => $request->get('kms_in'),
			'fuel_level_out' => $request->get('fuel_out'),
			'fuel_level_in' => $request->get('fuel_in'),
			'datetime_outgoing' => $request->get('datetime_out'),
			'datetime_incoming' => $request->get('datetime_in'),
			'petrol_card' => serialize($petrol_card),
			'lights' => serialize($lights),
			'invertor' => serialize($invertor),
			'car_mats' => serialize($car_mats),
			'int_damage' => serialize($int_damage),
			'int_lights' => serialize($int_lights),
			'ext_car' => serialize($ext_car),
			'tyre' => serialize($tyre),
			'ladder' => serialize($ladder),
			'leed' => serialize($leed),
			'power_tool' => serialize($power_tool),
			'ac' => serialize($ac),
			'head_light' => serialize($head_light),
			'lock' => serialize($lock),
			'windows' => serialize($windows),
			'condition' => serialize($condition),
			'oil_chk' => serialize($oil_chk),
			'suspension' => serialize($suspension),
			'tool_box' => serialize($tool_box),
            'road_system ' => serialize($road_system ),
            'card'=>serialize($card),
            'business_clearing'=>serialize($business_clearing),
            'import_system'=>serialize($import_system ),
            'shipping_permit'=>serialize($shipping_permit),
            'water_tank'=>serialize($water_tank),
            'engine_oil'=>serialize($engine_oil),
            'fuel_pump_system'=>serialize($fuel_pump_system),
            'engine_oil_drainage_system'=>serialize($engine_oil_drainage_system),
            'engine_air_duct_system'=>serialize($engine_air_duct_system),
            'dynamo'=>serialize($dynamo),
            'sewing'=>serialize($sewing),
            'the_burner_had_problems'=>serialize($the_burner_had_problems),
            'air'=>serialize($air),
            'gearbox'=>serialize($gearbox),
		]);

		return redirect()->route('vehicle_reviews');
	}

	public function vehicle_review_index()
    {
		$data['reviews'] = VehicleReviewModel::get();

		return view('vehicles.vehicle_review_index', $data);
	}

	public function review_edit($id) {
		$data['review'] = VehicleReviewModel::find($id);
		$data['vehicles'] = VehicleModel::get();
		return view('vehicles.vehicle_review_edit', $data);
	}

	public function update_vehicle_review(VehiclReviewRequest $request)
    {
		$petrol_card = array('flag' => $request->get('petrol_card'), 'text' => $request->get('petrol_card_text'));
		$lights = array('flag' => $request->get('lights'), 'text' => $request->get('lights_text'));
		$invertor = array('flag' => $request->get('invertor'), 'text' => $request->get('invertor_text'));
		$car_mats = array('flag' => $request->get('car_mats'), 'text' => $request->get('car_mats_text'));
		$int_damage = array('flag' => $request->get('int_damage'), 'text' => $request->get('int_damage_text'));
		$int_lights = array('flag' => $request->get('int_lights'), 'text' => $request->get('int_lights_text'));
		$ext_car = array('flag' => $request->get('ext_car'), 'text' => $request->get('ext_car_text'));
		$tyre = array('flag' => $request->get('tyre'), 'text' => $request->get('tyre_text'));
		$ladder = array('flag' => $request->get('ladder'), 'text' => $request->get('ladder_text'));
		$leed = array('flag' => $request->get('leed'), 'text' => $request->get('leed_text'));
		$power_tool = array('flag' => $request->get('power_tool'), 'text' => $request->get('power_tool_text'));
		$ac = array('flag' => $request->get('ac'), 'text' => $request->get('ac_text'));
		$head_light = array('flag' => $request->get('head_light'), 'text' => $request->get('head_light_text'));
		$lock = array('flag' => $request->get('lock'), 'text' => $request->get('lock_text'));
		$windows = array('flag' => $request->get('windows'), 'text' => $request->get('windows_text'));
		$condition = array('flag' => $request->get('condition'), 'text' => $request->get('condition_text'));
		$oil_chk = array('flag' => $request->get('oil_chk'), 'text' => $request->get('oil_chk_text'));
		$suspension = array('flag' => $request->get('suspension'), 'text' => $request->get('suspension_text'));
		$tool_box = array('flag' => $request->get('tool_box'), 'text' => $request->get('tool_box_text'));
        $road_system = array('flag' => $request->get('road_system'), 'text' => $request->get('road_system_text'));
        $card = array('flag' => $request->get('card'), 'text' => $request->get('card_text'));
        $business_clearing = array('flag' => $request->get('business_clearing'), 'text' => $request->get('business_clearing_text'));
        $import_system = array('flag' => $request->get('import_system'), 'text' => $request->get('import_system_text'));
        $shipping_permit = array('flag' => $request->get('shipping_permit'), 'text' => $request->get('shipping_permit_text'));
        $water_tank = array('flag' => $request->get('water_tank'), 'text' => $request->get('water_tank_text'));
        $engine_oil = array('flag' => $request->get('engine_oil'), 'text' => $request->get('engine_oil_text'));
        $fuel_pump_system = array('flag' => $request->get('fuel_pump_system'), 'text' => $request->get('fuel_pump_system_text'));
        $engine_oil_drainage_system = array('flag' => $request->get('engine_oil_drainage_system'), 'text' => $request->get('engine_oil_drainage_system_text'));
        $engine_air_duct_system = array('flag' => $request->get('engine_air_duct_system'), 'text' => $request->get('engine_air_duct_system_text'));
        $dynamo= array('flag' => $request->get('dynamo'), 'text' => $request->get('dynamo_text'));
        $sewing= array('flag' => $request->get('sewing'), 'text' => $request->get('sewing_text'));
        $the_burner_had_problems= array('flag' => $request->get('the_burner_had_problems'), 'text' => $request->get('the_burner_had_problems_text'));
        $air= array('flag' => $request->get('air'), 'text' => $request->get('air_text'));
        $gearbox= array('flag' => $request->get('gearbox'), 'text' => $request->get('gearbox_text'));

		$review = VehicleReviewModel::find($request->get('id'));
		$review->user_id = $request->get('user_id');
		$review->vehicle_id = $request->get('vehicle_id');
		$review->reg_no = $request->get('reg_no');
		$review->kms_outgoing = $request->get('kms_out');
		$review->kms_incoming = $request->get('kms_in');
		$review->fuel_level_out = $request->get('fuel_out');
		$review->fuel_level_in = $request->get('fuel_in');
		$review->datetime_outgoing = $request->get('datetime_out');
		$review->datetime_incoming = $request->get('datetime_in');
		$review->petrol_card = serialize($petrol_card);
		$review->lights = serialize($lights);
		$review->invertor = serialize($invertor);
		$review->car_mats = serialize($car_mats);
		$review->int_damage = serialize($int_damage);
		$review->int_lights = serialize($int_lights);
		$review->ext_car = serialize($ext_car);
		$review->tyre = serialize($tyre);
		$review->ladder = serialize($ladder);
		$review->leed = serialize($leed);
		$review->power_tool = serialize($power_tool);
		$review->ac = serialize($ac);
		$review->head_light = serialize($head_light);
		$review->lock = serialize($lock);
		$review->windows = serialize($windows);
		$review->condition = serialize($condition);
		$review->oil_chk = serialize($oil_chk);
		$review->suspension = serialize($suspension);
		$review->tool_box = serialize($tool_box);
        $review->road_system = serialize($road_system );
        $review->card=serialize($card);
        $review->business_clearing=serialize($business_clearing);
        $review->import_system=serialize($import_system );
        $review->shipping_permit=serialize($shipping_permit);
        $review->water_tank=serialize($water_tank);
        $review->engine_oil=serialize($engine_oil);
        $review->fuel_pump_system=serialize($fuel_pump_system);
        $review->engine_oil_drainage_system=serialize($engine_oil_drainage_system);
        $review->dynamo=serialize($dynamo);
        $review->sewing=serialize($sewing);
        $review->the_burner_had_problems=serialize($the_burner_had_problems);
        $review->air=serialize($air);
        $review->gearbox=serialize($gearbox);
		$review->save();

		return redirect()->route('vehicle_reviews');
	}

	public function destroy_vehicle_review(Request $request)
    {
		VehicleReviewModel::find($request->get('id'))->delete();

		return redirect()->route('vehicle_reviews');
	}

	public function view_vehicle_review($id)
    {
		$data['review'] = VehicleReviewModel::find($id);

		return view('vehicles.view_vehicle_review', $data);
    }

	public function print_vehicle_review($id)
    {
		$data['review'] = VehicleReviewModel::find($id);

		return view('vehicles.print_vehicle_review', $data);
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
			if(!Compartment::where('vehicle_id', $request->vehicle_id)->first()) {
				return $this->fail(
					__('validation.validate.not_found', [
						'attribute' => 'compartment'
					])
				);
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
			return redirect()->back()->withInput()->with(['error' => 'Compartment not found']);
		}

	    return view('vehicles.edit_compartment',compact('compartment'));
    }

	public function updateCompartment($id,Request $request)
	{
	    try {
            DB::BeginTransaction();
			$compartment = Compartment::find($id);

			if(!$compartment) {
				return $this->fail(
					__('validation.validate.not_found', [
						'attribute' => 'compartment'
					])
				);
			}

            $compartment->update([
				'name' => $request->name,
				'amount' => $request->capacity,
				'description' => $request->description
			]);
			DB::commit();
			
            return $this->ok($compartment);
        } catch (Exception $e) {
            DB::rollback();

            return redirect()->back()->withInput()->with(['error' => $e->getMessage()]);
        }
	}

	public function destroyCompartment($id,Request $request){
        try {
            DB::BeginTransaction();

            $compartment=Compartment::find($id);

            if(!$compartment)
            {
                return redirect()->back()->withInput()->with(['error' => 'Customer not found']);
            }

            $compartment->delete();

            DB::commit();
        } catch (Exception $e) {
            DB::rollback();

            return redirect()->back()->withInput()->with(['error' => $e->getMessage()]);
        }
    }
}