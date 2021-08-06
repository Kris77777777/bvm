<?php

namespace App\Http\Requests;

use App\Http\Requests\Request;
use Auth;
use Illuminate\Foundation\Http\FormRequest;

class UserRequest extends FormRequest {

	public function authorize() {

		return true;
	}

	public function rules() {
		return [
			'first_name' => 'required',
			'last_name' => 'required',
			'email' => 'required|email|unique:users,email,' . \Request::get("id"),
		];
	}
	public function messages() {
		return [
			'module.required' => 'You must select Permission',

		];
	}
}
