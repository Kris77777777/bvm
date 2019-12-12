<?php

namespace App\Http\Controllers;
use App\Http\Requests\Customers as CustomerRequest;
use App\Model\User;
// use App\Model\UserMeta;
use Illuminate\Http\Request;
use Validator;

class CustomersController extends Controller {
	public function index() {
		$data['data'] = User::whereUser_type("C")->get();
		return view("customers.index", $data);
	}
	public function create() {
		return view("customers.create");
	}
	public function store(CustomerRequest $request) {

		$id = User::create([
			"name" => $request->get("first_name") . " " . $request->get("last_name"),
			"email" => $request->get("email"),
			"password" => bcrypt("password"),
			"user_type" => "C",
			"api_token" => str_random(60),
		])->id;
		$user = User::find($id);
		$user->first_name = $request->get("first_name");
		$user->last_name = $request->get("last_name");
		$user->address = $request->get("address");
		$user->mobno = $request->get("phone");
		$user->gender = $request->get('gender');
		$user->save();
		/*
			$meta = new UserMeta();
			$meta->user_id = $id;
			$meta->first_name = $request->get("first_name");
			$meta->last_name = $request->get("last_name");
			$meta->address = $request->get("address");
			$meta->phone = $request->get("phone");
			$meta->save();
		*/
		return redirect()->route("customers.index");
	}
	public function ajax_store(Request $request) {
		$v = Validator::make($request->all(), [
			'first_name' => 'required',
			'last_name' => 'required',
			'email' => 'unique:users,email',
			'phone' => 'numeric',
		]);

		if ($v->fails()) {
			$d = 0;

		} else {
			$id = User::create([
				"name" => $request->get("first_name") . " " . $request->get("last_name"),
				"email" => $request->get("email"),
				"password" => bcrypt("password"),
				"user_type" => "C",
				"api_token" => str_random(60),
			])->id;
			$user = User::find($id);
			$user->first_name = $request->get("first_name");
			$user->last_name = $request->get("last_name");
			$user->address = $request->get("address");
			$user->mobno = $request->get("phone");
			$user->gender = $request->get('gender');
			$user->save();
			$d = User::whereUser_type("C")->get(["id", "name as text"]);

		}

		return $d;

	}
	public function destroy(Request $request) {
		// User::find($request->get('id'))->get_detail()->delete();
		User::find($request->get('id'))->user_data()->delete();
		User::find($request->get('id'))->delete();

		return redirect()->route('customers.index');
	}

	public function edit($id) {
		$index['data'] = User::whereId($id)->first();
		return view("customers.edit", $index);
	}
	public function update(CustomerRequest $request) {

		$user = User::whereId($request->get("id"))->first();
		$user->name = $request->get("first_name") . " " . $request->get("last_name");
		$user->email = $request->get('email');
		// $user->password = bcrypt($request->get("password"));
		// $user->save();
		$user->first_name = $request->get("first_name");
		$user->last_name = $request->get("last_name");
		$user->address = $request->get("address");
		$user->mobno = $request->get("phone");
		$user->gender = $request->get('gender');
		$user->save();

		/*
			$meta = UserMeta::whereUser_id($request->get('id'))->first();
			$meta->first_name = $request->get("first_name");
			$meta->last_name = $request->get("last_name");
			$meta->address = $request->get("address");
			$meta->phone = $request->get("phone");
			$meta->save();
		*/
		return redirect()->route("customers.index");
	}
}
