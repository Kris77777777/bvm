<?php

namespace App\Http\Controllers;
use App\Http\Requests\IncRequest;
use App\Model\IncCats;
use App\Model\IncomeModel;
use App\Model\VehicleModel;
use Auth;
use DB;
use Illuminate\Http\Request;

class Income extends Controller {
	public function index() {
		$data['vehicels'] = VehicleModel::whereIn_service(1)->get();
		$data['types'] = IncCats::get();
		$income = IncomeModel::whereDate('date', DB::raw('CURDATE()'));
		$data['today'] = $income->get();
		$data['total'] = $income->sum('amount');
		$data['date1'] = null;
		$data['date2'] = null;
		return view("income.index", $data);

	}

	public function store(IncRequest $request) {

		IncomeModel::create([
			"vehicle_id" => $request->get("vehicle_id"),
			"amount" => $request->get("revenue"),
			"user_id" => Auth::id(),
			"date" => $request->get('date'),
			"mileage" => $request->get("mileage"),
			"income_cat" => $request->get("income_type"),
		]);
		$v = VehicleModel::find($request->get("vehicle_id"));

		$v->mileage = $request->get("mileage");
		$v->save();
		return redirect()->route("income.index");

	}

	public function destroy(Request $request) {
		IncomeModel::find($request->get('id'))->delete();
		$income = IncomeModel::whereDate('date', DB::raw('CURDATE()'));
		$data['today'] = $income->get();
		$data['total'] = $income->sum('amount');
		return view("income.ajax_income", $data);
		// return redirect()->route('income.index');
	}

	public function income_records(Request $request) {

		$data['vehicels'] = VehicleModel::whereIn_service(1)->get();
		$data['types'] = IncCats::get();
		$data['today'] = IncomeModel::whereBetween('date', [$request->get('date1'), $request->get('date2')])->get();
		$data['total'] = IncomeModel::whereDate('date', DB::raw('CURDATE()'))->sum('amount');
		$data['date1'] = $request->date1;
		$data['date2'] = $request->date2;

		return view("income.index", $data);

	}

}
