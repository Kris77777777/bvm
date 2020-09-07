<?php

namespace App\Http\Controllers;

use App\Http\Requests\Customers as CustomerRequest;
use App\Model\Customer;
use App\Model\CustomerLocation;
use App\Model\CustomerLocationDirection;
use App\Model\Direction;
use App\Model\SubCustomer;
use App\Rules\UniqueCustomerNoEdit;
use Illuminate\Http\Request;
use League\Flysystem\Exception;
use PhpParser\Node\Scalar\MagicConst\Dir;
use App\Rules\UniqueCustomerNo;
use Validator;
use DB;
use App\Http\Resources\Customer\CustomerMobileResource as CustomerList;
class CustomersController extends Controller {

	public function index()
    {
        $only_columns = ['name'];

        $order = in_array(request('order'), $only_columns) ? request('order') : 'created_at';

        $search = request()->get('search');

        $sort=request()->get('sort');

        $q = Customer::where('deleted_at', null)
            ->when(filled($search), function ($q) {
                $q->where('name','LIKE', '%' . request()->get('search') . '%');

            })->orderBy($order ?? created_at, request('sort') ?? 'desc');

        $data['data']= $q->paginate(request('limit') ?? 15)
            ->appends([
                'search' => request('search'),
                'sort' => request('sort'),
                'order' => request('order'),
            ]);
		return view("customers.index", $data);
	}

	public function create()
    {
		return view("customers.create");
	}

	public function store(Request $request)
    {
        $request->validate([
            'customer_no'=>['required',new UniqueCustomerNo],
            'first_name' => 'required',
            'last_name' => 'required',
            'email' => 'unique:customers,email,' . ($this->id ?? 'NULL'), ',id,deleted_at,NULL',
            'phone' => 'numeric|unique',
            'gender' => 'required',
            'password'=> 'required_with:password_confirmation|same:password_confirmation',
            'password_confirmation' =>'required',
        ]);
                $id = Customer::create([
                    "name" => $request->get("first_name") . " " . $request->get("last_name"),
                    "email" => $request->get("email"),
                    "password" => bcrypt($request->get("password")),
                    "phone_number" => $request->get('phone'),
                    "user_type" => "C",
                    "api_token" => str_random(60),
                ])->id;
                $customer = Customer::find($id);
                $customer->first_name = $request->get("first_name");
                $customer->last_name = $request->get("last_name");
                $customer->address = $request->get("address");
                $customer->mobno = $request->get("phone");
                $customer->gender = $request->get('gender');
                $customer->customer_no = $request->get('customer_no');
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

	public function ajax_store(Request $request)
    {
		$v = Validator::make($request->all(), [
			'first_name' => 'required',
			'last_name' => 'required',
			'email' => 'unique:users,email',
			'phone' => 'numeric|unique',
		]);

		if ($v->fails())
		{
			$d = 0;
		} else {
			$id = Customer::create([
				"name" => $request->get("first_name") . " " . $request->get("last_name"),
				"email" => $request->get("email"),
				"password" => bcrypt("password"),
				"phone_number" => $request->get('phone'),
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

	public function destroy(Request $request)
    {
		// Customer::find($request->get('id'))->get_detail()->delete();
		Customer::find($request->get('id'))->customer_datas()->delete();
		Customer::find($request->get('id'))->delete();

		return redirect()->route('customers.index');
	}

	public function edit($id)
    {
		$data = Customer::findOrFail($id);

		$sub_customers=SubCustomer::where('customer_id',$id)->get();

		$customerLocations=CustomerLocation::with('province','station','sub_customer')->where('customer_id',$id)->get();

        return view("customers.edit", compact('data','customerLocations','sub_customers'));
	}

	public function update(Request $request)
    {
        $request->validate([
            'first_name' => 'required',
            'last_name' => 'required',
            'email' => 'unique:customers,email,' . ($request->id ?? 'NULL'), ',id,deleted_at,NULL',
            'phone' => 'numeric|unique:customers,phone_number,' . \Request::get("id"),
            'gender' => 'required',
            'customer_no'=>['required',new UniqueCustomerNoEdit]
        ]);
		$customer = Customer::whereId($request->get("id"))->first();
		$customer->name = $request->get("first_name") . " " . $request->get("last_name");
		$customer->email = $request->get('email');
		$customer->phone_number = $request->get('phone');
		// $customer->password = bcrypt($request->get("password"));
		// $customer->save();
		$customer->first_name = $request->get("first_name");
		$customer->last_name = $request->get("last_name");
		$customer->address = $request->get("address");
		$customer->mobno = $request->get("phone");
		$customer->gender = $request->get('gender');
		$customer->customer_no=$request->get('customer_no');
		$customer->save();
		CustomerLocation::where('customer_id',$request->id)->delete();
//		CustomerLocationDirection::where('customer_location_id',$request->id)->delete();
        CustomerLocation::create(['customer_id'=>$request->id,'latitude'=>$request->latitude,'longitude'=>$request->longitude,'address'=>$request->address]);
//        $num=count($request->direction);
//        for($i=0;$i<$num;$i++){
//            CustomerLocationDirection::create([
//                "customer_location_id" =>$request->id,
//                "direction_id" => $request->direction[$i]
//            ]);
//        }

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

    public function listAll()
    {
        $customers=Customer::all()->map(function ($customer)
        {
            return [
                'id' => $customer->id,
                'name' => $customer->name
            ];
        });

        return $this->ok($customers ?? []);
    }

    public function password_change(Request $request) {
        $validator = Validator::make($request->all(), [
            'password' => 'required_with:password_confirmation|same:password_confirmation',
            'password_confirmation' =>'required'
        ]);

        if ($validator->passes()) {
            $user = Customer::find($request->get("customer_id"));
            $user->password = bcrypt($request->get("password"));
            $user->save();
            return response()->json(['success'=>'Added new records.']);
        } else {
            return response()->json(['error'=>$validator->errors()->all()]);

        }
    }
}