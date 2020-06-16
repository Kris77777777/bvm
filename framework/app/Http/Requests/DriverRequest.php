<?php
namespace App\Http\Requests;
use App\Http\Requests\Request;
use App\Rules\UniqueContractNumberEdit;
use App\Rules\UniqueEIdEdit;
use App\Rules\UniqueLicenceNumberEdit;
use Auth;
use Illuminate\Foundation\Http\FormRequest;
class DriverRequest extends FormRequest {
	public function authorize() {
		if (Auth::user()->user_type == "S" || Auth::user()->user_type == "O") {
			return true;
		} else {
			abort(404);
		}
	}
	public function rules() {
		if ($this->request->has("edit")) {
			return [
				'first_name' => 'required',
				'last_name' => 'required',
				'address' => 'required',
				'phone' => 'required|numeric',
				'email' => 'required|email|unique:users,email,' . \Request::get("id"),
				'start_date' => 'date',
                'employee_id' => ['required', new UniqueEIdEdit],
                'license_number' => ['required', new UniqueLicenceNumberEdit],
                'contract_number' => ['required', new UniqueContractNumberEdit],
			];
		} else {
			return [
				'first_name' => 'required',
				'last_name' => 'required',
				'address' => 'required',
				'phone' => 'required|numeric',
				'email' => 'required|email|unique:users,email,' . \Request::get("id"),
				'exp_date' => 'required|date|after:tomorrow',
				'start_date' => 'date',
			];
		}
	}
}
