<?php

namespace App\Http\Requests;

use App\Http\Requests\Request;
use Auth;
use Illuminate\Foundation\Http\FormRequest;

class VehicleRequest extends FormRequest {

	public function authorize() {
		// if (Auth::user()->user_type == "S" || Auth::user()->user_type == "O") {
		// 	return true;
		// } else {
		// 	abort(404);
		// }
		return true;
	}

	public function rules() {
		return [
			'make' => 'required',
			'model' => 'required',
			'year' => 'required|numeric',
			'horse_power' => 'nullable|integer',
			'brand' => 'required',
			'lic_exp_date' => 'required',
			'reg_exp_date' => 'required',
			'license_plate' => 'required|unique:vehicles,license_plate,' . \Request::get("id") . ',id,deleted_at,NULL',
			// 'int_mileage' => 'required|alpha_num',
			// 'vehicle_image' => 'image|mimes:jpg,png,gif',
		];
	}
}
