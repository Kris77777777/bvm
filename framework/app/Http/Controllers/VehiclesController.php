<?php

namespace App\Http\Controllers;
use App\Core\MediaLib;
use App\Http\Requests\InsuranceRequest;
use App\Http\Requests\VehicleRequest;
use App\Http\Requests\VehiclReviewRequest;
// use App\Model\AcquisitionModel;
use App\Model\Compartment;
use App\Model\Driver;
use App\Model\DriverLogsModel;
// use App\Model\InsuranceModel;
use App\Model\DriverVehicleModel;
use App\Model\FuelModel;
use App\Model\NotificationUser;
use App\Model\ServiceReminderModel;
use App\Model\User;
use App\Model\VehicleGroupModel;
use App\Model\VehicleModel;
use App\Model\VehicleReviewModel;
use App\Model\VehicleTypeModel;
use Auth;
use DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Input;
use League\Flysystem\Exception;
use Redirect;

class VehiclesController extends Controller {

    public function index()
    {
        $only_columns = ['type.displayname','make','model','color','license_plate'];

        $order = in_array(request('order'), $only_columns) ? request('order') : 'created_at';

        $search = request()->get('search');

        $sort=request()->get('sort');

        $q =VehicleModel::with('compartments')->where('deleted_at', null)
            ->when(filled($search), function ($q) {

                $q->where('model','LIKE', '%' . request()->get('search') . '%');

            })->orderBy($order, request('sort') ?? 'desc');

        $index['data']= $q->paginate(request('limit') ?? 15)
            ->appends([
                'search' => request('search'),
                'sort' => request('sort'),
                'order' => request('order'),
            ]);
        ;


//        $index['data'] = VehicleModel::with('compartments')->paginate(request('limit') ?? 15);

		return view("vehicles.index", $index);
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

		return redirect()->route('vehicles.index');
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

	public function update(VehicleRequest $request)
    {
        try {
            $vehicle = $request->get('id');
            $user = VehicleModel::find($request->get("id"));
            $form_data = $request->all();
            unset($form_data['vehicle_image']);
            unset($form_data['documents']);
            unset($form_data['udf']);
            $user->update($form_data);

//		if ($request->get("in_service"))
//		{
//			$user->in_service = 1;
//		} else {
//			$user->in_service = 0;
//		}
//            $user->int_mileage = $request->get("int_mileage");
            $user->lic_exp_date = formatDateBack($request->get('lic_exp_date'));
            $user->reg_exp_date = formatDateBack($request->get('reg_exp_date'));
            $user->udf = serialize($request->get('udf'));
            if($request->ve_image) {
                $user->vehicle_image = MediaLib::generateImageBase64($request->ve_image);
            }
            $user->save();

            return $this->ok();
        } catch (Exception $e) {
            report($e);
            return $this->fail($e->getMessage(), 500);
        }

//		return Redirect::route("vehicles.index");
	}

	public function store(Request $request)
    {
        try {
            $request->validate([
                'make' => 'required',
                'model' => 'required',
                'year' => 'required|numeric',
                'engine_type' => 'required',
                'horse_power' => 'integer',
                'color' => 'required',
                'vin' => 'required',
                'license_expiry_date' => 'required',
                'register_expiry_date' => 'required',
                'license_plate' => 'required|unique:vehicles',
//                'int_mileage' => 'required|alpha_num',
                'maximum_delivery_distance'=>'',
                'fuel_consumption'=>'required',
                'pump_built_in'=>'required',
                'pump_consumption'=>'required',
//                'fuel_for_mission'=>'required',
                'vehicle_image'=>'required',
                'vehicle_type'=>'required',
                'vehicle_group'=>'required'
            ]);

                \Illuminate\Support\Facades\DB::beginTransaction();
            $user_id = $request->get('user_id');
            $vehicle = VehicleModel::create([
                'make' => $request->get("make"),
                'model' => $request->get("model"),
                'model_kh' =>$request->get('model_kh'),
                'color_kh'=>$request->get('color_kh'),
                // 'type' => $request->get("type"),
                'year' => $request->get("year"),
                'engine_type' => $request->get("engine_type"),
                'horse_power' => $request->get("horse_power"),
                'color' => $request->get("color"),
                'vin' => $request->get("vin"),
                'license_plate' => $request->get("license_plate"),
//                'int_mileage' => $request->get("int_mileage"),
                'group_id' => $request->get('vehicle_group'),
                'user_id' => $request->get('user_id'),
                'lic_exp_date' => formatDateBack($request->get('license_expiry_date')),
                'reg_exp_date' => formatDateBack($request->get('register_expiry_date')),
                'in_service' => $request->get("in_service"),
                'type_id' => $request->get('vehicle_type'),
                 'maximum_delivery_distance'=>$request->get('maximum_delivery_distance'),
                 'fuel_consumption'=>$request->get('fuel_consumption'),
                 'pump_built_in' =>$request->get('pump_built_in'),
                 'pump_consumption'=>$request->get('pump_consumption'),
//                 'fuel_for_mission'=>$request->get('fuel_for_mission'),
                 'vehicle_image' => MediaLib::generateImageBase64($request->vehicle_image),
            ])->id;

            $meta = VehicleModel::find($vehicle);
            $meta->setMeta([
                'ins_number' => "",
                'ins_exp_date' => "",
                'documents' => "",
            ]);
            $meta->udf = serialize($request->get('udf'));

            $meta->save();

            DB::commit();
            return $this->ok();
        } catch (Exception $e) {
            DB::rollBack();
            return $this->fail('Can not add vehicle', 200);
        }



//		$user_id = $request->get('user_id');
//		$vehicle = VehicleModel::create([
//			'make' => $request->get("make"),
//			'model' => $request->get("model"),
//			'model_kh' =>$request->get('model_kh'),
//			'color_kh'=>$request->get('color_kh'),
//			// 'type' => $request->get("type"),
//			'year' => $request->get("year"),
//			'engine_type' => $request->get("engine_type"),
//			'horse_power' => $request->get("horse_power"),
//			'color' => $request->get("color"),
//			'vin' => $request->get("vin"),
//			'license_plate' => $request->get("license_plate"),
//			'int_mileage' => $request->get("int_mileage"),
//			'group_id' => $request->get('group_id'),
//			'user_id' => $request->get('user_id'),
//			'lic_exp_date' => formatDateBack($request->get('lic_exp_date')),
//			'reg_exp_date' => formatDateBack($request->get('reg_exp_date')),
//			'in_service' => $request->get("in_service"),
//			'type_id' => $request->get('type_id'),
//			// 'vehicle_image' => $request->get('vehicle_image'),
//		])->id;
//
//		if (Input::hasFile('vehicle_image') && Input::file('vehicle_image')->isValid())
//		{
//			$this->upload_file(Input::file('vehicle_image'), "vehicle_image", $vehicle);
//		}
//
//		// $vehicle->insurance()->Create(
//		// 	[
//		// 		'ins_number' => "",
//		// 	]
//
//		// );
//		$meta = VehicleModel::find($vehicle);
//		$meta->setMeta([
//			'ins_number' => "",
//			'ins_exp_date' => "",
//			'documents' => "",
//		]);
//		$meta->udf = serialize($request->get('udf'));
//
//		$meta->save();
//
//		$vehicle_id = $vehicle;
//
////		return redirect("vehicles/" . $vehicle_id . "/edit?tab=vehicle");
//        return Redirect::route("vehicles.index");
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

    public function createCompartment(Request $request)
    {
        $request->validate([
            'name'=>'required',
            'vehicleId'=>'required',
            'capacity'=>'required'
        ]);
	    try{
            Compartment::create(['name'=>$request->name,'vehicle_id'=>$request->vehicleId,'amount'=>$request->capacity]);

            return redirect('vehicles/'.$request->vehicleId.'/edit#compartment');
	    }catch (Exception $e){
	        report($e);
        }
    }

    public function editCompartment($id){
	    $compartment=Compartment::where('id',$id)->first();
	    $vehicleModel=VehicleModel::where('id',$compartment->vehicle_id)->first();

	    return view('vehicles.editCompartment',compact('compartment','vehicleModel'));
    }

    public function updateCompartment($id,Request $request){
	    try {
            DB::BeginTransaction();

            $vehicle_compartment=Compartment::find($id);

            if(!$vehicle_compartment)
            {
                return redirect()->back()->withInput()->with(['error' => 'Customer not found']);
            }
            $vehicle_compartment->update($request->only('name', 'vehicle_id', 'amount'));
            DB::commit();
            return redirect('vehicles/'.$request->vehicle_id.'/edit#compartment');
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