<?php

namespace App\Http\Controllers;

use App\Http\Requests\Customers as CustomerRequest;
use App\Model\Customer;
use Illuminate\Http\Request;
use Validator;

class CustomersController extends Controller {
	public function index() {
		$data['data'] = Customer::all();
		return view("customers.index", $data);
	}
	public function create() {
		return view("customers.create");
	}
	public function store(CustomerRequest $request) {
		$id = Customer::create([
			"name" => $request->get("first_name") . " " . $request->get("last_name"),
			"email" => $request->get("email"),
			"password" => bcrypt($request->get("password")),
			"user_type" => "C",
			"api_token" => str_random(60),
		])->id;
		$customer = Customer::find($id);
		$customer->first_name = $request->get("first_name");
		$customer->last_name = $request->get("last_name");
		$customer->address = $request->get("address");
		$customer->mobno = $request->get("phone");
		$customer->gender = $request->get('gender');
		$customer->save();

		/*
			$meta = new CustomerMeta();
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
			$id = Customer::create([
				"name" => $request->get("first_name") . " " . $request->get("last_name"),
				"email" => $request->get("email"),
				"password" => bcrypt("password"),
				"user_type" => "C",
				"api_token" => str_random(60),
			])->id;
			$customer = Customer::find($id);
			$customer->first_name = $request->get("first_name");
			$customer->last_name = $request->get("last_name");
			$customer->address = $request->get("address");
			$customer->mobno = $request->get("phone");
			$customer->gender = $request->get('gender');
			$customer->save();

		}

		return $d;

	}
	public function destroy(Request $request) {
		// Customer::find($request->get('id'))->get_detail()->delete();
		Customer::find($request->get('id'))->customer_data()->delete();
		Customer::find($request->get('id'))->delete();

		return redirect()->route('customers.index');
	}

	public function edit($id) {
		$index['data'] = Customer::whereId($id)->first();
		return view("customers.edit", $index);
	}
	public function update(CustomerRequest $request) {

		$customer = Customer::whereId($request->get("id"))->first();
		$customer->name = $request->get("first_name") . " " . $request->get("last_name");
		$customer->email = $request->get('email');
		// $customer->password = bcrypt($request->get("password"));
		// $customer->save();
		$customer->first_name = $request->get("first_name");
		$customer->last_name = $request->get("last_name");
		$customer->address = $request->get("address");
		$customer->mobno = $request->get("phone");
		$customer->gender = $request->get('gender');
		$customer->save();

		/*
			$meta = CustomerMeta::whereCustomer_id($request->get('id'))->first();
			$meta->first_name = $request->get("first_name");
			$meta->last_name = $request->get("last_name");
			$meta->address = $request->get("address");
			$meta->phone = $request->get("phone");
			$meta->save();
		*/
		return redirect()->route("customers.index");
	}
    public function location(){
        return view('customers.customerLocation');
    }
}
