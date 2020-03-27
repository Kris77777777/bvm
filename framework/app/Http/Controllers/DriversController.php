<?php

namespace App\Http\Controllers;

use App\Http\Requests\DriverRequest;
use App\Model\Bookings;
use App\Model\Driver;
use App\Model\DriverLogsModel;
use App\Model\DriverVehicleModel;
use App\Model\ExpCats;
use App\Model\IncCats;
use App\Model\NotificationUser;
use App\Model\ServiceItemsModel;
use App\Model\User;
use App\Model\VehicleModel;
use App\Rules\UniqueContractNumber;
use App\Rules\UniqueEId;
use App\Rules\UniqueLicenceNumber;
use Auth;
use DB;
use Firebase;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Input;
use Redirect;

class DriversController extends Controller {
	public function index() {
		$index['data'] = Driver::all();
		return view("drivers.index", $index);
	}
	public function destroy(Request $request)
    {
		Driver::find($request->get('id'))->driver_data()->delete();
		Driver::find($request->get('id'))->delete();
		return redirect()->route('drivers.index');
	}
	public function create()
    {
        $exclude = DriverVehicleModel::select('vehicle_id')->get('vehicle_id')->pluck('vehicle_id')->toArray();
		$data['vehicles'] = VehicleModel::whereIn('id', $exclude)->get();//VehicleModel::orderBy('name', 'DESC')->where('id', '!=',$exclude)->get()
        $data['phone_code'] = array('+93' => '+93',
			'+358' => '+358',
			'+355' => '+355',
			'+213' => '+213',
			'+1 684' => '+1 684',
			'+376' => '+376',
			'+244' => '+244',
			'+1 264' => '+1 264',
			'+672' => '+672',
			'+1268' => '+1268',
			'+54' => '+54',
			'+374' => '+374',
			'+297' => '+297',
			'+61' => '+61',
			'+43' => '+43',
			'+994' => '+994',
			'+1 242' => '+1 242',
			'+973' => '+973',
			'+880' => '+880',
			'+1 246' => '+1 246',
			'+375' => '+375',
			'+32' => '+32',
			'+501' => '+501',
			'+229' => '+229',
			'+1 441' => '+1 441',
			'+975' => '+975',
			'+591' => '+591',
			'+387' => '+387',
			'+267' => '+267',
			'+55' => '+55',
			'+246' => '+246',
			'+673' => '+673',
			'+359' => '+359',
			'+226' => '+226',
			'+257' => '+257',
			'+855' => '+855',
			'+237' => '+237',
			'+1' => '+1',
			'+238' => '+238',
			'+ 345' => '+ 345',
			'+236' => '+236',
			'+235' => '+235',
			'+56' => '+56',
			'+86' => '+86',
			'+61' => '+61',
			'+61' => '+61',
			'+57' => '+57',
			'+269' => '+269',
			'+242' => '+242',
			'+243' => '+243',
			'+682' => '+682',
			'+506' => '+506',
			'+225' => '+225',
			'+385' => '+385',
			'+53' => '+53',
			'+357' => '+357',
			'+420' => '+420',
			'+45' => '+45',
			'+253' => '+253',
			'+1 767' => '+1 767',
			'+1 849' => '+1 849',
			'+593' => '+593',
			'+20' => '+20',
			'+503' => '+503',
			'+240' => '+240',
			'+291' => '+291',
			'+372' => '+372',
			'+251' => '+251',
			'+500' => '+500',
			'+298' => '+298',
			'+679' => '+679',
			'+358' => '+358',
			'+33' => '+33',
			'+594' => '+594',
			'+689' => '+689',
			'+241' => '+241',
			'+220' => '+220',
			'+995' => '+995',
			'+49' => '+49',
			'+233' => '+233',
			'+350' => '+350',
			'+30' => '+30',
			'+299' => '+299',
			'+1 473' => '+1 473',
			'+590' => '+590',
			'+1 671' => '+1 671',
			'+502' => '+502',
			'+44' => '+44',
			'+224' => '+224',
			'+245' => '+245',
			'+595' => '+595',
			'+509' => '+509',
			'+379' => '+379',
			'+504' => '+504',
			'+852' => '+852',
			'+36' => '+36',
			'+354' => '+354',
			'+91' => '+91',
			'+62' => '+62',
			'+98' => '+98',
			'+964' => '+964',
			'+353' => '+353',
			'+44' => '+44',
			'+972' => '+972',
			'+39' => '+39',
			'+1 876' => '+1 876',
			'+81' => '+81',
			'+44' => '+44',
			'+962' => '+962',
			'+7 7' => '+7 7',
			'+254' => '+254',
			'+686' => '+686',
			'+850' => '+850',
			'+82' => '+82',
			'+965' => '+965',
			'+996' => '+996',
			'+856' => '+856',
			'+371' => '+371',
			'+961' => '+961',
			'+266' => '+266',
			'+231' => '+231',
			'+218' => '+218',
			'+423' => '+423',
			'+370' => '+370',
			'+352' => '+352',
			'+853' => '+853',
			'+389' => '+389',
			'+261' => '+261',
			'+265' => '+265',
			'+60' => '+60',
			'+960' => '+960',
			'+223' => '+223',
			'+356' => '+356',
			'+692' => '+692',
			'+596' => '+596',
			'+222' => '+222',
			'+230' => '+230',
			'+262' => '+262',
			'+52' => '+52',
			'+691' => '+691',
			'+373' => '+373',
			'+377' => '+377',
			'+976' => '+976',
			'+382' => '+382',
			'+1664' => '+1664',
			'+212' => '+212',
			'+258' => '+258',
			'+95' => '+95',
			'+264' => '+264',
			'+674' => '+674',
			'+977' => '+977',
			'+31' => '+31',
			'+599' => '+599',
			'+687' => '+687',
			'+64' => '+64',
			'+505' => '+505',
			'+227' => '+227',
			'+234' => '+234',
			'+683' => '+683',
			'+672' => '+672',
			'+1 670' => '+1 670',
			'+47' => '+47',
			'+968' => '+968',
			'+92' => '+92',
			'+680' => '+680',
			'+970' => '+970',
			'+507' => '+507',
			'+675' => '+675',
			'+595' => '+595',
			'+51' => '+51',
			'+63' => '+63',
			'+872' => '+872',
			'+48' => '+48',
			'+351' => '+351',
			'+1 939' => '+1 939',
			'+974' => '+974',
			'+40' => '+40',
			'+7' => '+7',
			'+250' => '+250',
			'+262' => '+262',
			'+590' => '+590',
			'+290' => '+290',
			'+1 869' => '+1 869',
			'+1 758' => '+1 758',
			'+590' => '+590',
			'+508' => '+508',
			'+1 784' => '+1 784',
			'+685' => '+685',
			'+378' => '+378',
			'+239' => '+239',
			'+966' => '+966',
			'+221' => '+221',
			'+381' => '+381',
			'+248' => '+248',
			'+232' => '+232',
			'+65' => '+65',
			'+421' => '+421',
			'+386' => '+386',
			'+677' => '+677',
			'+252' => '+252',
			'+27' => '+27',
			'+500' => '+500',
			'+34' => '+34',
			'+94' => '+94',
			'+249' => '+249',
			'+597' => '+597',
			'+47' => '+47',
			'+268' => '+268',
			'+46' => '+46',
			'+41' => '+41',
			'+963' => '+963',
			'+886' => '+886',
			'+992' => '+992',
			'+255' => '+255',
			'+66' => '+66',
			'+670' => '+670',
			'+228' => '+228',
			'+690' => '+690',
			'+676' => '+676',
			'+1 868' => '+1 868',
			'+216' => '+216',
			'+90' => '+90',
			'+993' => '+993',
			'+1 649' => '+1 649',
			'+688' => '+688',
			'+256' => '+256',
			'+380' => '+380',
			'+971' => '+971',
			'+44' => '+44',
			'+1' => '+1',
			'+598' => '+598',
			'+998' => '+998',
			'+678' => '+678',
			'+58' => '+58',
			'+84' => '+84',
			'+1 284' => '+1 284',
			'+1 340' => '+1 340',
			'+681' => '+681',
			'+967' => '+967',
			'+260' => '+260',
			'+263' => '+263');
		return view("drivers.create", $data);
	}
	public function edit(Driver $driver)
    {
//        if ($driver->user_type != "D") {
//			return redirect("drivers");
//		}
        $exclude = DriverVehicleModel::select('vehicle_id')->where('vehicle_id', '!=', $driver->vehicle_id)->get('vehicle_id')->pluck('vehicle_id')->toArray();
		$vehicles = VehicleModel::whereNotIn('id', $exclude)->get();
		$phone_code = array('+93' => '+93',
			'+358' => '+358',
			'+355' => '+355',
			'+213' => '+213',
			'+1 684' => '+1 684',
			'+376' => '+376',
			'+244' => '+244',
			'+1 264' => '+1 264',
			'+672' => '+672',
			'+1268' => '+1268',
			'+54' => '+54',
			'+374' => '+374',
			'+297' => '+297',
			'+61' => '+61',
			'+43' => '+43',
			'+994' => '+994',
			'+1 242' => '+1 242',
			'+973' => '+973',
			'+880' => '+880',
			'+1 246' => '+1 246',
			'+375' => '+375',
			'+32' => '+32',
			'+501' => '+501',
			'+229' => '+229',
			'+1 441' => '+1 441',
			'+975' => '+975',
			'+591' => '+591',
			'+387' => '+387',
			'+267' => '+267',
			'+55' => '+55',
			'+246' => '+246',
			'+673' => '+673',
			'+359' => '+359',
			'+226' => '+226',
			'+257' => '+257',
			'+855' => '+855',
			'+237' => '+237',
			'+1' => '+1',
			'+238' => '+238',
			'+ 345' => '+ 345',
			'+236' => '+236',
			'+235' => '+235',
			'+56' => '+56',
			'+86' => '+86',
			'+61' => '+61',
			'+61' => '+61',
			'+57' => '+57',
			'+269' => '+269',
			'+242' => '+242',
			'+243' => '+243',
			'+682' => '+682',
			'+506' => '+506',
			'+225' => '+225',
			'+385' => '+385',
			'+53' => '+53',
			'+357' => '+357',
			'+420' => '+420',
			'+45' => '+45',
			'+253' => '+253',
			'+1 767' => '+1 767',
			'+1 849' => '+1 849',
			'+593' => '+593',
			'+20' => '+20',
			'+503' => '+503',
			'+240' => '+240',
			'+291' => '+291',
			'+372' => '+372',
			'+251' => '+251',
			'+500' => '+500',
			'+298' => '+298',
			'+679' => '+679',
			'+358' => '+358',
			'+33' => '+33',
			'+594' => '+594',
			'+689' => '+689',
			'+241' => '+241',
			'+220' => '+220',
			'+995' => '+995',
			'+49' => '+49',
			'+233' => '+233',
			'+350' => '+350',
			'+30' => '+30',
			'+299' => '+299',
			'+1 473' => '+1 473',
			'+590' => '+590',
			'+1 671' => '+1 671',
			'+502' => '+502',
			'+44' => '+44',
			'+224' => '+224',
			'+245' => '+245',
			'+595' => '+595',
			'+509' => '+509',
			'+379' => '+379',
			'+504' => '+504',
			'+852' => '+852',
			'+36' => '+36',
			'+354' => '+354',
			'+91' => '+91',
			'+62' => '+62',
			'+98' => '+98',
			'+964' => '+964',
			'+353' => '+353',
			'+44' => '+44',
			'+972' => '+972',
			'+39' => '+39',
			'+1 876' => '+1 876',
			'+81' => '+81',
			'+44' => '+44',
			'+962' => '+962',
			'+7 7' => '+7 7',
			'+254' => '+254',
			'+686' => '+686',
			'+850' => '+850',
			'+82' => '+82',
			'+965' => '+965',
			'+996' => '+996',
			'+856' => '+856',
			'+371' => '+371',
			'+961' => '+961',
			'+266' => '+266',
			'+231' => '+231',
			'+218' => '+218',
			'+423' => '+423',
			'+370' => '+370',
			'+352' => '+352',
			'+853' => '+853',
			'+389' => '+389',
			'+261' => '+261',
			'+265' => '+265',
			'+60' => '+60',
			'+960' => '+960',
			'+223' => '+223',
			'+356' => '+356',
			'+692' => '+692',
			'+596' => '+596',
			'+222' => '+222',
			'+230' => '+230',
			'+262' => '+262',
			'+52' => '+52',
			'+691' => '+691',
			'+373' => '+373',
			'+377' => '+377',
			'+976' => '+976',
			'+382' => '+382',
			'+1664' => '+1664',
			'+212' => '+212',
			'+258' => '+258',
			'+95' => '+95',
			'+264' => '+264',
			'+674' => '+674',
			'+977' => '+977',
			'+31' => '+31',
			'+599' => '+599',
			'+687' => '+687',
			'+64' => '+64',
			'+505' => '+505',
			'+227' => '+227',
			'+234' => '+234',
			'+683' => '+683',
			'+672' => '+672',
			'+1 670' => '+1 670',
			'+47' => '+47',
			'+968' => '+968',
			'+92' => '+92',
			'+680' => '+680',
			'+970' => '+970',
			'+507' => '+507',
			'+675' => '+675',
			'+595' => '+595',
			'+51' => '+51',
			'+63' => '+63',
			'+872' => '+872',
			'+48' => '+48',
			'+351' => '+351',
			'+1 939' => '+1 939',
			'+974' => '+974',
			'+40' => '+40',
			'+7' => '+7',
			'+250' => '+250',
			'+262' => '+262',
			'+590' => '+590',
			'+290' => '+290',
			'+1 869' => '+1 869',
			'+1 758' => '+1 758',
			'+590' => '+590',
			'+508' => '+508',
			'+1 784' => '+1 784',
			'+685' => '+685',
			'+378' => '+378',
			'+239' => '+239',
			'+966' => '+966',
			'+221' => '+221',
			'+381' => '+381',
			'+248' => '+248',
			'+232' => '+232',
			'+65' => '+65',
			'+421' => '+421',
			'+386' => '+386',
			'+677' => '+677',
			'+252' => '+252',
			'+27' => '+27',
			'+500' => '+500',
			'+34' => '+34',
			'+94' => '+94',
			'+249' => '+249',
			'+597' => '+597',
			'+47' => '+47',
			'+268' => '+268',
			'+46' => '+46',
			'+41' => '+41',
			'+963' => '+963',
			'+886' => '+886',
			'+992' => '+992',
			'+255' => '+255',
			'+66' => '+66',
			'+670' => '+670',
			'+228' => '+228',
			'+690' => '+690',
			'+676' => '+676',
			'+1 868' => '+1 868',
			'+216' => '+216',
			'+90' => '+90',
			'+993' => '+993',
			'+1 649' => '+1 649',
			'+688' => '+688',
			'+256' => '+256',
			'+380' => '+380',
			'+971' => '+971',
			'+44' => '+44',
			'+1' => '+1',
			'+598' => '+598',
			'+998' => '+998',
			'+678' => '+678',
			'+58' => '+58',
			'+84' => '+84',
			'+1 284' => '+1 284',
			'+1 340' => '+1 340',
			'+681' => '+681',
			'+967' => '+967',
			'+260' => '+260',
			'+263' => '+263');

		NotificationUser::where('user_id', auth()->user()->id)
                        ->where('user_type', User::class)
                        ->where(function ($q) {
                            $q->where('read', 0)
                                ->orWhereNull('read');
                        })
                        ->whereHas('notification', function ($q) use ($driver) {
                                $q->where('type', 'renew_driver_licence')
                                    ->where('type_id', $driver->id);
                        })
                        ->update(['read' => 1]);

		return view("drivers.edit", compact("driver", "phone_code", 'vehicles'));
	}

	private function upload_file($file, $field, $id) {
		$destinationPath = './uploads'; // upload path
		$extension = $file->getClientOriginalExtension();
		$fileName1 = Str::uuid() . '.' . $extension;
		$file->move($destinationPath, $fileName1);
		$driver = Driver::find($id);
		$driver->setMeta([$field => $fileName1]);
		$driver->save();
	}
	public function update(DriverRequest $request) {
		$id = $request->get('id');
		$driver = Driver::find($id);
		if ($driver->vehicle_id != $request->vehicle_id) {
			$vehicle = VehicleModel::find($request->get('vehicle_id'));
			$vehicle->driver_id = $driver->id;
			$vehicle->save();
			DriverLogsModel::create(['driver_id' => $driver->id, 'vehicle_id' => $request->get('vehicle_id'), 'date' => date('Y-m-d H:i:s')]);
			DriverVehicleModel::updateOrCreate(['driver_id' => $driver->id], ['vehicle_id' => $request->get('vehicle_id'), 'driver_id' => $driver->id]);
		}
		if (Input::hasFile('driver_image') && Input::file('driver_image')->isValid()){
			$this->upload_file(Input::file('driver_image'), "driver_image", $id);
		}
		if (Input::hasFile('license_image') && Input::file('license_image')->isValid()) {
			$this->upload_file(Input::file('license_image'), "license_image", $id);
			$driver->id_proof_type = "License";
			$driver->save();
		}
		if (Input::hasFile('documents')) {
			$this->upload_file(Input::file('documents'), "documents", $id);
		}
		// dd($request->all());
		$driver->name = $request->get("first_name") . " " . $request->get("last_name");
		$driver->email = $request->get('email');
		$driver->save();
		// $driver->driver_image = $request->get('driver_image');
		$form_data = $request->all();
		unset($form_data['driver_image']);
		unset($form_data['documents']);
		unset($form_data['license_image']);
		$driver->setMeta($form_data);
		$driver->save();
		return Redirect::route("drivers.index");
	}
	public function store(Request $request) {
		$request->validate([
			'emp_id' => ['required', new UniqueEId],
			'license_number' => ['required', new UniqueLicenceNumber],
			'contract_number' => ['required', new UniqueContractNumber],
			'first_name' => 'required',
			'last_name' => 'required',
			'address' => 'required',
			'phone' => 'required|numeric',
			'email' => 'required|email|unique:users,email,' . \Request::get("id"),
			'exp_date' => 'required|date|date_format:Y-m-d|after:tomorrow',
			'start_date' => 'date|date_format:Y-m-d',
            'vehicle_id' => 'required'
		]);
		$id = Driver::create([
			"name" => $request->get("first_name") . " " . $request->get("last_name"),
			"email" => $request->get("email"),
			"password" => bcrypt($request->get("password")),
			"user_type" => "D",
			'api_token' => str_random(60),
		])->id;
		$driver = Driver::find($id);
		if(Input::hasFile('driver_image') && Input::file('driver_image')->isValid()){
			$this->upload_file(Input::file('driver_image'), "driver_image", $id);
		}
		if (Input::hasFile('license_image') && Input::file('license_image')->isValid()) {
			$this->upload_file(Input::file('license_image'), "license_image", $id);
			$driver->id_proof_type = "License";
			$driver->save();
		}
		if (Input::hasFile('documents')) {
			$this->upload_file(Input::file('documents'), "documents", $id);
		}
		$form_data = $request->all();
		unset($form_data['driver_image']);
		unset($form_data['documents']);
		unset($form_data['license_image']);
		$driver->setMeta($form_data);
		$driver->save();
		$vehicle = VehicleModel::find($request->get('vehicle_id'));

		if($vehicle) {
            $vehicle->driver_id = $driver->id;
            $vehicle->save();
        }

		DriverLogsModel::create(['driver_id' => $driver->id, 'vehicle_id' => $request->get('vehicle_id'), 'date' => date('Y-m-d H:i:s')]);
		DriverVehicleModel::updateOrCreate(['vehicle_id' => $request->get('vehicle_id')], ['vehicle_id' => $request->get('vehicle_id'), 'driver_id' => $driver->id]);
		return Redirect::route("drivers.index");
	}
	public function enable($id) {
		// $driver = DriverMeta::whereDriver_id($id)->first();
		$driver = Driver::find($id);
		$driver->is_active = 1;
		$driver->save();
		return Redirect::route("drivers.index");
	}
	public function disable($id) {
		// $driver = DriverMeta::whereDriver_id($id)->first();
		$driver = Driver::find($id);
		$driver->is_active = 0;
		$driver->save();
		return Redirect::route("drivers.index");
	}
	public function my_bookings() {
		$data['data'] = Bookings::orderBy('id', 'desc')->whereDriver_id(Auth::user()->id)->get();
		// dd($data['data']);
		return view('drivers.my_bookings', $data);
	}

	public function yearly() {
		$d_id = Auth::user()->id;
		$bookings = Bookings::where('driver_id', $d_id)->get();
		$v_id = array('0');
		foreach ($bookings as $key) {
			if ($key->vehicle_id != null) {
				$v_id[] = $key->vehicle_id;
			}

		}

		$years = DB::select(DB::raw("select distinct year(date) as years from income  union select distinct year(date) as years from expense order by years desc"));
		$y = array();
		foreach ($years as $year) {
			$y[$year->years] = $year->years;
		}

		if ($years == null) {

			$y[] = date('Y');

		}
		$data['vehicles'] = VehicleModel::whereIn('id', $v_id)->get();

		$data['year_select'] = date("Y");

		$data['vehicle_select'] = null;
		$data['years'] = $y;
		$in = join(",", $v_id);
		$data['income'] = DB::select(DB::raw("select sum(amount) as income from income where deleted_at is null and year(date)=" . date("Y") . " and vehicle_id in(" . $in . ")"));
		$data['expenses'] = DB::select(DB::raw("select sum(amount) as expense from expense where  deleted_at is null and year(date)=" . date("Y") . " and vehicle_id in(" . $in . ")"));
		$data['expense_by_cat'] = DB::select(DB::raw("select type,expense_type,sum(amount) as expense from expense where deleted_at is null and year(date)=" . date("Y") . "  and vehicle_id in(" . $in . ") group by expense_type,type"));

		$data['income_by_cat'] = DB::select(DB::raw("select income_cat,sum(amount) as amount from income where deleted_at is null and year(date)=" . date("Y") . " and vehicle_id in(" . $in . ") group by income_cat"));
		$ss = ServiceItemsModel::get();
		foreach ($ss as $s) {
			$c[$s->id] = $s->description;
		}
		$kk = ExpCats::get();
		foreach ($kk as $k) {
			$b[$k->id] = $k->name;
		}
		$hh = IncCats::get();
		foreach ($hh as $k) {
			$i[$k->id] = $k->name;
		}
		$data['service'] = $c;
		$data['expense_cats'] = $b;
		$data['income_cats'] = $i;
		$data['result'] = "";
		$data['yearly_income'] = $this->yearly_income();
		$data['yearly_expense'] = $this->yearly_expense();
		return view('drivers.yearly', $data);
	}
	public function yearly_post(Request $request) {
		$d_id = Auth::user()->id;
		$bookings = Bookings::where('driver_id', $d_id)->get();
		$v_id = array();
		foreach ($bookings as $key) {
			$v_id[] = $key->vehicle_id;
		}
		$years = DB::select(DB::raw("select distinct year(date) as years from income  union select distinct year(date) as years from expense order by years desc"));
		$y = array();
		$b = array();
		$i = array();
		foreach ($years as $year) {
			$y[$year->years] = $year->years;
		}
		if ($years == null) {
			$y = ['2017', '2016'];
		}
		$data['vehicles'] = VehicleModel::whereIn('id', $v_id)->get();
		$data['year_select'] = $request->get("year");
		$data['vehicle_select'] = $request->get("vehicle_id");
		$data['yearly_income'] = $this->yearly_income();
		$data['yearly_expense'] = $this->yearly_expense();
		$vk = "";
		if ($data['vehicle_select'] != "") {
			$vk = " and vehicle_id=" . $data['vehicle_select'];
		}
		$data['income'] = DB::select(DB::raw("select sum(amount) as income from income where deleted_at is null and year(date)=" . $data['year_select'] . $vk));
		$data['expenses'] = DB::select(DB::raw("select sum(amount) as expense from expense where deleted_at is null and year(date)=" . $data['year_select'] . $vk));
		$data['expense_by_cat'] = DB::select(DB::raw("select type,expense_type,sum(amount) as expense from expense where deleted_at is null and year(date)=" . $data['year_select'] . "$vk group by expense_type,type"));
		$data['income_by_cat'] = DB::select(DB::raw("select income_cat,sum(amount) as amount from income where deleted_at is null and year(date)=" . $data['year_select'] . "$vk group by income_cat"));
		$ss = ServiceItemsModel::get();
		foreach ($ss as $s) {
			$c[$s->id] = $s->description;
		}
		$kk = ExpCats::get();
		foreach ($kk as $k) {
			$b[$k->id] = $k->name;
		}
		$hh = IncCats::get();
		foreach ($hh as $k) {
			$i[$k->id] = $k->name;
		}
		$data['service'] = $c;
		$data['expense_cats'] = $b;
		$data['income_cats'] = $i;
		$data['years'] = $y;
		$data['result'] = "";
		return view('drivers.yearly', $data);
	}
	public function monthly() {
		$d_id = Auth::user()->id;
		$bookings = Bookings::where('driver_id', $d_id)->get();
		$v_id = array('0');
		foreach ($bookings as $key) {
			if ($key->vehicle_id != null) {
				$v_id[] = $key->vehicle_id;
			}
		}
		$years = DB::select(DB::raw("select distinct year(date) as years from income  union select distinct year(date) as years from expense order by years desc"));
		$y = array();
		foreach ($years as $year) {
			$y[$year->years] = $year->years;
		}
		if ($years == null) {
			$y[] = date('Y');
		}
		$data['vehicles'] = VehicleModel::whereIn('id', $v_id)->get();
		$data['year_select'] = date("Y");
		$data['month_select'] = date("n");
		$data['vehicle_select'] = null;
		$data['years'] = $y;
		$data['yearly_income'] = $this->yearly_income();
		$data['yearly_expense'] = $this->yearly_expense();
		$in = join(",", $v_id);
		$data['income'] = DB::select(DB::raw("select sum(amount) as income from income where deleted_at is null and year(date)=" . date("Y") . " and month(date)=" . date("n") . " and vehicle_id in(" . $in . ")"));
		$data['expenses'] = DB::select(DB::raw("select sum(amount) as expense from expense where deleted_at is null and year(date)=" . date("Y") . " and month(date)=" . $data['month_select'] . " and vehicle_id in(" . $in . ")"));
		$data['expense_by_cat'] = DB::select(DB::raw("select type,expense_type,sum(amount) as expense from expense where deleted_at is null and year(date)=" . date("Y") . " and month(date)=" . date("n") . " and vehicle_id in(" . $in . ") group by expense_type,type"));
		$data['income_by_cat'] = DB::select(DB::raw("select income_cat,sum(amount) as amount from income where deleted_at is null and year(date)=" . date("Y") . " and month(date)=" . date("n") . " and vehicle_id in(" . $in . ") group by income_cat"));
		$ss = ServiceItemsModel::get();
		foreach ($ss as $s) {
			$c[$s->id] = $s->description;
		}
		$kk = ExpCats::get();
		foreach ($kk as $k) {
			$b[$k->id] = $k->name;
		}
		$hh = IncCats::get();
		foreach ($hh as $k) {
			$i[$k->id] = $k->name;
		}
		$data['service'] = $c;
		$data['expense_cats'] = $b;
		$data['income_cats'] = $i;
		$data['result'] = "";
		return view("drivers.monthly", $data);
	}
	public function monthly_post(Request $request) {
		$d_id = Auth::user()->id;
		$bookings = Bookings::where('driver_id', $d_id)->get();
		$v_id = array('0');
		foreach ($bookings as $key) {
			if ($key->vehicle_id != null) {
				$v_id[] = $key->vehicle_id;
			}
		}
		$years = DB::select(DB::raw("select distinct year(date) as years from income  union select distinct year(date) as years from expense order by years desc"));
		$y = array();
		$b = array();
		$i = array();
		$c = array();
		foreach ($years as $year) {
			$y[$year->years] = $year->years;
		}
		if ($years == null) {
			$y = ['2017', '2016'];
		}
		$data['vehicles'] = VehicleModel::whereIn('id', $v_id)->get();
		$data['year_select'] = $request->get("year");
		$data['month_select'] = $request->get("month");
		$data['vehicle_select'] = $request->get("vehicle_id");
		$data['yearly_income'] = $this->yearly_income();
		$data['yearly_expense'] = $this->yearly_expense();
		$vk = "";
		if ($data['vehicle_select'] != "") {
			$vk = " and vehicle_id=" . $data['vehicle_select'];
		}
		$data['income'] = DB::select(DB::raw("select sum(amount) as income from income where deleted_at is null and year(date)=" . $data['year_select'] . " and month(date)=" . $data['month_select'] . $vk));
		$data['expenses'] = DB::select(DB::raw("select sum(amount) as expense from expense where deleted_at is null and year(date)=" . $data['year_select'] . " and month(date)=" . $data['month_select'] . $vk));
		$data['expense_by_cat'] = DB::select(DB::raw("select type,expense_type,sum(amount) as expense from expense where deleted_at is null and year(date)=" . $data['year_select'] . " and month(date)=" . $data['month_select'] . "$vk group by expense_type,type"));
		$data['income_by_cat'] = DB::select(DB::raw("select income_cat,sum(amount) as amount from income where deleted_at is null and year(date)=" . $data['year_select'] . " and month(date)=" . $data['month_select'] . "$vk group by income_cat"));
		$ss = ServiceItemsModel::get();
		foreach ($ss as $s) {
			$c[$s->id] = $s->description;
		}
		$kk = ExpCats::get();
		foreach ($kk as $k) {
			$b[$k->id] = $k->name;
		}
		$hh = IncCats::get();
		foreach ($hh as $k) {
			$i[$k->id] = $k->name;
		}
		$data['service'] = $c;
		$data['expense_cats'] = $b;
		$data['income_cats'] = $i;
		$data['years'] = $y;
		$data['result'] = "";
		return view("drivers.monthly", $data);
	}
	private function yearly_income() {
		$d_id = Auth::user()->id;
		$bookings = Bookings::where('driver_id', $d_id)->get();
		$v_id = array('0');
		foreach ($bookings as $key) {
			if ($key->vehicle_id != null) {
				$v_id[] = $key->vehicle_id;
			}
		}
		$in = join(",", $v_id);
		$incomes = DB::select('select monthname(date) as mnth,sum(amount) as tot from income where year(date)=? and  deleted_at is null and vehicle_id in(' . $in . ') group by month(date)', [date("Y")]);
		$months = ["January" => 0, "February" => 0, "March" => 0, "April" => 0, "May" => 0, "June" => 0, "July" => 0, "August" => 0, "September" => 0, "October" => 0, "November" => 0, "December" => 0];
		$income2 = array();
		foreach ($incomes as $income) {
			$income2[$income->mnth] = $income->tot;
		}
		$yr = array_merge($months, $income2);
		return implode(",", $yr);
	}
	private function yearly_expense() {
		$d_id = Auth::user()->id;
		$bookings = Bookings::where('driver_id', $d_id)->get();
		$v_id = array('0');
		foreach ($bookings as $key) {
			if ($key->vehicle_id != null) {
				$v_id[] = $key->vehicle_id;
			}
		}
		$in = join(",", $v_id);
		$incomes = DB::select('select monthname(date) as mnth,sum(amount) as tot from expense where year(date)=? and  deleted_at is null and vehicle_id in(' . $in . ') group by month(date)', [date("Y")]);
		$months = ["January" => 0, "February" => 0, "March" => 0, "April" => 0, "May" => 0, "June" => 0, "July" => 0, "August" => 0, "September" => 0, "October" => 0, "November" => 0, "December" => 0];
		$income2 = array();
		foreach ($incomes as $income) {
			$income2[$income->mnth] = $income->tot;
		}
		$yr = array_merge($months, $income2);
		return implode(",", $yr);
	}

	// driver records from firebase
	public function firebase() {
		$data = Firebase::get('/Driver_Locations/', ["orderBy" => '"user_type"', "equalTo" => '"D"']);
		// $data = Firebase::get('/Driver_Locations/');
		// dd($data);
		$details = json_decode($data, true);
		dd($details);
		$markers = array();
		foreach ($details as $d) {
			// echo $d['user_name'] . "</br>";
			if ($d['user_type'] == "D") {

				$markers[] = array("id" => $d["user_id"], "name" => $d["user_name"], "position" => ["lat" => $d['latitude'], "long" => $d['longitude'], 'av' => $d['availability']],
				);
			}
		}
		// dd($markers);
	}

	protected $all_data = array(
        array("latitude"=>"-83.64824","longitude"=>"38.72563","user_name"=>"Geoffrey Heath","availability"=>"0","user_id"=>1),
        array("latitude"=>"-43.89679","longitude"=>"56.88738","user_name"=>"Cedric Brock","availability"=>"1","user_id"=>2),
        array("latitude"=>"49.33761","longitude"=>"-42.05144","user_name"=>"Tad Simpson","availability"=>"1","user_id"=>3),
        array("latitude"=>"75.8927","longitude"=>"28.65486","user_name"=>"Myles Beck","availability"=>"0","user_id"=>4),
        array("latitude"=>"20.42419","longitude"=>"-122.23761","user_name"=>"Berk Short","availability"=>"0","user_id"=>5),
        array("latitude"=>"-80.38793","longitude"=>"-78.98269","user_name"=>"Joshua Schultz","availability"=>"1","user_id"=>6),
        array("latitude"=>"89.88204","longitude"=>"39.91432","user_name"=>"Lane Rodriguez","availability"=>"0","user_id"=>7),
        array("latitude"=>"69.42858","longitude"=>"171.73959","user_name"=>"Oren Dennis","availability"=>"0","user_id"=>8),
        array("latitude"=>"-8.61499","longitude"=>"0.64103","user_name"=>"Aquila Knowles","availability"=>"0","user_id"=>9),
        array("latitude"=>"85.80026","longitude"=>"140.90085","user_name"=>"Castor Harrington","availability"=>"1","user_id"=>10),
        array("latitude"=>"65.86052","longitude"=>"-87.27816","user_name"=>"Ezekiel Joyner","availability"=>"0","user_id"=>11),
        array("latitude"=>"-33.64993","longitude"=>"-72.72566","user_name"=>"Cain Mcfarland","availability"=>"1","user_id"=>12),
        array("latitude"=>"25.91192","longitude"=>"-170.16778","user_name"=>"Andrew Cardenas","availability"=>"1","user_id"=>13),
        array("latitude"=>"-7.99951","longitude"=>"63.03696","user_name"=>"August Padilla","availability"=>"1","user_id"=>14),
        array("latitude"=>"14.02315","longitude"=>"59.6818","user_name"=>"Justin Hernandez","availability"=>"0","user_id"=>15),
        array("latitude"=>"32.02476","longitude"=>"125.88928","user_name"=>"Jasper Chavez","availability"=>"1","user_id"=>16),
        array("latitude"=>"41.92693","longitude"=>"-104.15747","user_name"=>"Erich Mckay","availability"=>"0","user_id"=>17),
        array("latitude"=>"-72.31519","longitude"=>"-57.46036","user_name"=>"Charles Green","availability"=>"1","user_id"=>18),
        array("latitude"=>"86.66526","longitude"=>"76.24009","user_name"=>"Solomon Page","availability"=>"1","user_id"=>19),
        array("latitude"=>"-19.48869","longitude"=>"72.40611","user_name"=>"Steven Howe","availability"=>"0","user_id"=>20),
        array("latitude"=>"72.19215","longitude"=>"-161.22747","user_name"=>"Elliott Calderon","availability"=>"0","user_id"=>21),
        array("latitude"=>"20.12843","longitude"=>"122.38019","user_name"=>"Levi Adkins","availability"=>"1","user_id"=>22),
        array("latitude"=>"-21.98199","longitude"=>"-55.65397","user_name"=>"Garth Rivas","availability"=>"1","user_id"=>23),
        array("latitude"=>"-39.66532","longitude"=>"-2.31534","user_name"=>"Wallace Strickland","availability"=>"1","user_id"=>24),
        array("latitude"=>"22.75233","longitude"=>"74.69579","user_name"=>"Nasim Daniel","availability"=>"0","user_id"=>25),
        array("latitude"=>"-7.11249","longitude"=>"126.68484","user_name"=>"Seth Frank","availability"=>"1","user_id"=>26),
        array("latitude"=>"67.63945","longitude"=>"-94.02763","user_name"=>"Davis Cruz","availability"=>"1","user_id"=>27),
        array("latitude"=>"69.55643","longitude"=>"69.53267","user_name"=>"Yardley Luna","availability"=>"1","user_id"=>28),
        array("latitude"=>"-82.07791","longitude"=>"-84.39944","user_name"=>"Jonah Burch","availability"=>"1","user_id"=>29),
        array("latitude"=>"-75.81379","longitude"=>"45.86404","user_name"=>"Kadeem Sanchez","availability"=>"1","user_id"=>30),
        array("latitude"=>"60.56705","longitude"=>"106.48061","user_name"=>"Declan Kirk","availability"=>"0","user_id"=>31),
        array("latitude"=>"-21.75015","longitude"=>"-164.6222","user_name"=>"Kenyon Oliver","availability"=>"0","user_id"=>32),
        array("latitude"=>"-64.98596","longitude"=>"159.85263","user_name"=>"Boris Cooper","availability"=>"0","user_id"=>33),
        array("latitude"=>"71.281","longitude"=>"123.1282","user_name"=>"Bruce Winters","availability"=>"0","user_id"=>34),
        array("latitude"=>"-68.58035","longitude"=>"-54.47373","user_name"=>"Zane Best","availability"=>"1","user_id"=>35),
        array("latitude"=>"-2.3166","longitude"=>"152.58501","user_name"=>"Garth Ashley","availability"=>"1","user_id"=>36),
        array("latitude"=>"-23.1534","longitude"=>"38.57166","user_name"=>"Aaron Potter","availability"=>"0","user_id"=>37),
        array("latitude"=>"79.53002","longitude"=>"161.86751","user_name"=>"Knox Griffith","availability"=>"0","user_id"=>38),
        array("latitude"=>"87.23695","longitude"=>"2.11068","user_name"=>"Joel Bryant","availability"=>"0","user_id"=>39),
        array("latitude"=>"-45.11144","longitude"=>"116.96611","user_name"=>"Gary Briggs","availability"=>"1","user_id"=>40),
        array("latitude"=>"-79.08235","longitude"=>"120.68389","user_name"=>"Calvin Allen","availability"=>"1","user_id"=>41),
        array("latitude"=>"73.03856","longitude"=>"-132.41218","user_name"=>"Dane Blair","availability"=>"0","user_id"=>42),
        array("latitude"=>"6.26008","longitude"=>"166.132","user_name"=>"Patrick Skinner","availability"=>"1","user_id"=>43),
        array("latitude"=>"16.65066","longitude"=>"-38.39578","user_name"=>"Finn Pratt","availability"=>"0","user_id"=>44),
        array("latitude"=>"-27.59516","longitude"=>"79.13796","user_name"=>"Devin Morrow","availability"=>"0","user_id"=>45),
        array("latitude"=>"42.44602","longitude"=>"-43.13951","user_name"=>"Fritz Rhodes","availability"=>"1","user_id"=>46),
        array("latitude"=>"-11.56054","longitude"=>"99.54873","user_name"=>"Fitzgerald Pollard","availability"=>"0","user_id"=>47),
        array("latitude"=>"37.40922","longitude"=>"-69.44094","user_name"=>"Brendan Burnett","availability"=>"1","user_id"=>48),
        array("latitude"=>"65.24427","longitude"=>"-47.35441","user_name"=>"Neville Sargent","availability"=>"0","user_id"=>49),
        array("latitude"=>"-42.9621","longitude"=>"-120.71198","user_name"=>"Keith Townsend","availability"=>"0","user_id"=>50),
        array("latitude"=>"50.31351","longitude"=>"95.32487","user_name"=>"Wallace Fitzpatrick","availability"=>"1","user_id"=>51),
        array("latitude"=>"52.63059","longitude"=>"77.69181","user_name"=>"Harlan Huff","availability"=>"1","user_id"=>52),
        array("latitude"=>"-60.09734","longitude"=>"90.63648","user_name"=>"Ian Morrow","availability"=>"1","user_id"=>53),
        array("latitude"=>"-89.50786","longitude"=>"-174.84801","user_name"=>"Macon Harvey","availability"=>"0","user_id"=>54),
        array("latitude"=>"-51.22117","longitude"=>"-138.56128","user_name"=>"Wang Calderon","availability"=>"1","user_id"=>55),
        array("latitude"=>"79.21845","longitude"=>"111.37545","user_name"=>"Amal Blackburn","availability"=>"1","user_id"=>56),
        array("latitude"=>"-28.79301","longitude"=>"-119.05341","user_name"=>"Hashim Stanley","availability"=>"1","user_id"=>57),
        array("latitude"=>"9.30458","longitude"=>"143.20971","user_name"=>"Connor Marquez","availability"=>"1","user_id"=>58),
        array("latitude"=>"-17.17389","longitude"=>"-26.146","user_name"=>"Griffin Salinas","availability"=>"1","user_id"=>59),
        array("latitude"=>"-17.94278","longitude"=>"166.47975","user_name"=>"Hamilton Good","availability"=>"0","user_id"=>60),
        array("latitude"=>"80.68646","longitude"=>"31.30316","user_name"=>"Carter Meyers","availability"=>"0","user_id"=>61),
        array("latitude"=>"-30.51075","longitude"=>"-2.08722","user_name"=>"Garth Hernandez","availability"=>"0","user_id"=>62),
        array("latitude"=>"40.55808","longitude"=>"-70.34401","user_name"=>"Josiah Ingram","availability"=>"1","user_id"=>63),
        array("latitude"=>"39.06326","longitude"=>"164.2877","user_name"=>"Lionel Haynes","availability"=>"0","user_id"=>64),
        array("latitude"=>"-7.8279","longitude"=>"37.32824","user_name"=>"Wing Page","availability"=>"0","user_id"=>65),
        array("latitude"=>"-66.96222","longitude"=>"-106.18119","user_name"=>"Cade Tran","availability"=>"1","user_id"=>66),
        array("latitude"=>"25.34694","longitude"=>"113.06929","user_name"=>"Sebastian Walsh","availability"=>"0","user_id"=>67),
        array("latitude"=>"-86.51044","longitude"=>"-81.72068","user_name"=>"Darius Silva","availability"=>"0","user_id"=>68),
        array("latitude"=>"35.36013","longitude"=>"116.56091","user_name"=>"Ulysses Irwin","availability"=>"0","user_id"=>69),
        array("latitude"=>"31.71907","longitude"=>"155.90952","user_name"=>"Garrett Lloyd","availability"=>"0","user_id"=>70),
        array("latitude"=>"45.84584","longitude"=>"30.03026","user_name"=>"Rooney Gomez","availability"=>"1","user_id"=>71),
        array("latitude"=>"41.71249","longitude"=>"-80.53294","user_name"=>"Daquan Bowen","availability"=>"1","user_id"=>72),
        array("latitude"=>"24.65215","longitude"=>"-124.64036","user_name"=>"John Knowles","availability"=>"0","user_id"=>73),
        array("latitude"=>"-35.8174","longitude"=>"-40.80888","user_name"=>"Abraham Pena","availability"=>"0","user_id"=>74),
        array("latitude"=>"32.12467","longitude"=>"-12.51931","user_name"=>"Barrett Lloyd","availability"=>"1","user_id"=>75),
        array("latitude"=>"-39.59716","longitude"=>"-156.6732","user_name"=>"Rajah Berger","availability"=>"1","user_id"=>76),
        array("latitude"=>"34.53223","longitude"=>"86.99134","user_name"=>"Jesse Church","availability"=>"1","user_id"=>77),
        array("latitude"=>"-36.58444","longitude"=>"80.76348","user_name"=>"Christopher Burks","availability"=>"0","user_id"=>78),
        array("latitude"=>"33.86991","longitude"=>"-127.59395","user_name"=>"Dominic Mcintosh","availability"=>"0","user_id"=>79),
        array("latitude"=>"41.37465","longitude"=>"160.77398","user_name"=>"Lee Franks","availability"=>"1","user_id"=>80),
        array("latitude"=>"-75.97684","longitude"=>"-105.17719","user_name"=>"Dante Swanson","availability"=>"0","user_id"=>81),
        array("latitude"=>"42.11241","longitude"=>"-67.60257","user_name"=>"Price Faulkner","availability"=>"0","user_id"=>82),
        array("latitude"=>"-6.62393","longitude"=>"93.42686","user_name"=>"Cruz Nunez","availability"=>"1","user_id"=>83),
        array("latitude"=>"-41.50137","longitude"=>"70.55381","user_name"=>"Harding Cochran","availability"=>"0","user_id"=>84),
        array("latitude"=>"48.99482","longitude"=>"110.02578","user_name"=>"Cooper Manning","availability"=>"1","user_id"=>85),
        array("latitude"=>"-23.04329","longitude"=>"70.50784","user_name"=>"Chadwick Haney","availability"=>"1","user_id"=>86),
        array("latitude"=>"-55.61392","longitude"=>"-58.76128","user_name"=>"Hakeem Myers","availability"=>"1","user_id"=>87),
        array("latitude"=>"-42.75696","longitude"=>"-84.5289","user_name"=>"Eric Hensley","availability"=>"1","user_id"=>88),
        array("latitude"=>"-22.68862","longitude"=>"-59.77884","user_name"=>"Kareem Vazquez","availability"=>"0","user_id"=>89),
        array("latitude"=>"51.42158","longitude"=>"127.73714","user_name"=>"Lionel Boyd","availability"=>"1","user_id"=>90),
        array("latitude"=>"-40.73742","longitude"=>"-142.11857","user_name"=>"Roth Washington","availability"=>"0","user_id"=>91),
        array("latitude"=>"17.08308","longitude"=>"26.26706","user_name"=>"Dominic Reed","availability"=>"0","user_id"=>92),
        array("latitude"=>"52.14372","longitude"=>"-46.42907","user_name"=>"Harding Leblanc","availability"=>"1","user_id"=>93),
        array("latitude"=>"77.44082","longitude"=>"-38.71419","user_name"=>"Thaddeus Lindsay","availability"=>"1","user_id"=>94),
        array("latitude"=>"-35.54016","longitude"=>"163.54309","user_name"=>"Caesar Jackson","availability"=>"1","user_id"=>95),
        array("latitude"=>"23.84424","longitude"=>"21.3503","user_name"=>"Andrew Gillespie","availability"=>"0","user_id"=>96),
        array("latitude"=>"87.03913","longitude"=>"3.98931","user_name"=>"Cade Berry","availability"=>"1","user_id"=>97),
        array("latitude"=>"-7.94122","longitude"=>"117.06544","user_name"=>"Troy Strickland","availability"=>"1","user_id"=>98),
        array("latitude"=>"28.89414","longitude"=>"132.54972","user_name"=>"Xander Levine","availability"=>"0","user_id"=>99),
        array("latitude"=>"9.21934","longitude"=>"-143.79746","user_name"=>"Keane Everett","availability"=>"0","user_id"=>100)
    );

	public function driver_maps() {
//		$data = Firebase::get('/Driver_Locations/', ["orderBy" => '"user_type"', "equalTo" => '"D"']);
//		$all_data = json_decode($data, true);
		$drivers = array();

        $all_data = $this->all_data;

		foreach ($all_data as $d) {
			if (isset($d['latitude']) && isset($d['longitude'])) {
				if ($d['latitude'] != null || $d['longitude'] != null) {
					$drivers[] = array('user_name' => $d['user_name'], 'availability' => $d['availability'],
						'user_id' => $d['user_id'],
					);
				}
			}
		}
		$index['details'] = $drivers;
		// dd($drivers);
		return view('driver_maps', $index);
	}
	public function markers() {
		// $data = Firebase::get('/Driver_Locations/');
		$data = Firebase::get('/Driver_Locations/', ["orderBy" => '"user_type"', "equalTo" => '"D"']);
		$details = json_decode($data, true);
		// dd($details);
		$markers = array();
		foreach ($details as $d) {
			if (isset($d['latitude']) && isset($d['longitude'])) {
				if ($d['latitude'] != null || $d['longitude'] != null) {
					if ($d['availability'] == "1") {
						$icon = "online.png";
						$status = "Online";
					} else {
						$icon = "offline.png";
						$status = "Offline";
					}
					$markers[] = array("id" => $d["user_id"], "name" => $d["user_name"], "position" => ["lat" => $d['latitude'], "long" => $d['longitude']], "icon" => $icon, 'status' => $status);
				}
			}
		}
		return json_encode($markers);
	}
	//temp
	public function markers_filter($id) {
		// $data = Firebase::get('/Driver_Locations/');
		$data = Firebase::get('/Driver_Locations/', ["orderBy" => '"user_type"', "equalTo" => '"D"']);
		$details = json_decode($data, true);
		// dd($details);
		$markers = array();
		foreach ($details as $d) {
			if (isset($d['latitude']) && isset($d['longitude'])) {
				if ($d['latitude'] != null || $d['longitude'] != null) {
					if ($d['availability'] == "1") {
						$icon = "online.png";
						$status = "Online";
					} else {
						$icon = "offline.png";
						$status = "Offline";
					}
					if ($id == 1) {
						if ($d['availability'] == "1") {
							$markers[] = array("id" => $d["user_id"], "name" => $d["user_name"], "position" => ["lat" => $d['latitude'], "long" => $d['longitude']], "icon" => $icon, 'status' => $status);
						}
					}if ($id == 0) {
						if ($d['availability'] == "0") {
							$markers[] = array("id" => $d["user_id"], "name" => $d["user_name"], "position" => ["lat" => $d['latitude'], "long" => $d['longitude']], "icon" => $icon, 'status' => $status);
						}
					}if ($id == 2) {
						$markers[] = array("id" => $d["user_id"], "name" => $d["user_name"], "position" => ["lat" => $d['latitude'], "long" => $d['longitude']], "icon" => $icon, 'status' => $status);
					}
				}
			}
		}
		return json_encode($markers);
	}
	// marker with status selection in dropdown
	public function track_markers($id) {
		$data = Firebase::get('/Driver_Locations/', ["orderBy" => '"user_type"', "equalTo" => '"D"']);
		$details = json_decode($data, true);
		// dd($details);
		$markers = array();
		foreach ($details as $d) {
			if (isset($d['latitude']) && isset($d['longitude'])) {
				if ($d['latitude'] != null || $d['longitude'] != null) {
					if ($d['availability'] == "1") {
						$icon = "online.png";
						$status = "Online";
					} else {
						$icon = "offline.png";
						$status = "Offline";
					}
					if ($id == 1) {
						if ($d['availability'] == "1") {
							$markers[] = array("id" => $d["user_id"], "name" => $d["user_name"], "position" => ["lat" => $d['latitude'], "long" => $d['longitude']], "icon" => $icon, 'status' => $status);
						}
					}if ($id == 0) {
						if ($d['availability'] == "0") {
							$markers[] = array("id" => $d["user_id"], "name" => $d["user_name"], "position" => ["lat" => $d['latitude'], "long" => $d['longitude']], "icon" => $icon, 'status' => $status);
						}
					}if ($id == 2) {
						$markers[] = array("id" => $d["user_id"], "name" => $d["user_name"], "position" => ["lat" => $d['latitude'], "long" => $d['longitude']], "icon" => $icon, 'status' => $status);
					}
					// //appending $new in our array
					// array_unshift($arr, $new);
					// //now make it unique.
					// $final = array_unique($arr);
				}
			}
		}
		return json_encode($markers);
	}

	// view of single driver tracking
	public function track_driver($id) {
//		$data = Firebase::get('/Driver_Locations/', ["orderBy" => '"user_type"', "equalTo" => '"D"']);
//        $details = $index['details'] = json_decode($data, true);

        $details = $index['details'] = $this->all_data;

        foreach ($details as $d) {
			if ($d['user_id'] == $id) {
				if ($d['availability'] == "1") {
					$icon = "online.png";
					$status = "Online";
				} else {
					$icon = "offline.png";
					$status = "Offline";
				}
				if (isset($d['latitude']) && isset($d['longitude'])) {
					$index['driver'] = array("id" => $d["user_id"], "name" => $d["user_name"], "position" => ["lat" => $d['latitude'], "long" => $d['longitude']], "icon" => $icon, 'status' => $status);
				}
			}

		}
		// dd($index['driver']);
		return view('track_driver', $index);
	}

	public function single_driver($id) {
		$data = Firebase::get('/Driver_Locations/', ["orderBy" => '"user_type"', "equalTo" => '"D"']);
		$details = json_decode($data, true);
		foreach ($details as $d) {
			if ($d['user_id'] == $id) {
				if ($d['availability'] == "1") {
					$icon = "online.png";
					$status = "Online";
				} else {
					$icon = "offline.png";
					$status = "Offline";
				}
				$driver = [array("id" => $d["user_id"], "name" => $d["user_name"], "position" => ["lat" => $d['latitude'], "long" => $d['longitude']], "icon" => $icon, 'status' => $status)];
			}
		}
		return json_encode($driver);
	}
	// sample marker data
	public function markers1() {
		$markerData = [0 => array("id" => 1, "name" => "Truck 1", "position" => ["lat" => 30.218135, "long" => -92.031441]), 1 => array("id" => 2, "name" => "Truck 2", "position" => ["lat" => 30.216652, "long" => -92.009468]), 2 => array("id" => 3, "name" => "Truck 3", "position" => ["lat" => 30.227925, "long" => -91.996078]),
			3 => array("id" => 4, "name" => "Truck 4", "position" => ["lat" => 30.245335, "long" => -92.043211]),
			4 => array("id" => 5, "name" => "Truck 5", "position" => ["lat" => 30.245425, "long" => -92.020111]), 5 => array("id" => 6, "name" => "Truck 5", "position" => ["lat" => 30.256335, "long" => -92.086211]),
		];
		return json_encode($markerData);
	}
}
