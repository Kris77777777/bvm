<?php

namespace App\Http\Controllers;

use App\Http\Requests\Customers as CustomerRequest;
use App\Core\MediaLib;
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

        $search = request()->search;

        $sort=request()->sort;

        $q = Customer::where('deleted_at', null)
            ->when(filled($search), function ($q) {
                $q->where('name','LIKE', '%' . request()->search . '%');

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
		$validator = Validator::make($request->all(), [
            'customer_no'=>['required',new UniqueCustomerNo],
            'first_name' => 'required',
            'last_name' => 'required',
            'email' => 'unique:customers,email,' . ($this->id ?? 'NULL'), ',id,deleted_at,NULL',
            'phone' => 'numeric|unique:customers,phone_number,' . ($this->id ?? 'NULL'), ',id,deleted_at,NULL',
			'gender' => 'required',
			'password' => 'required|string|min:8|confirmed|regex:/^(?=.*?[A-Z])(?=.*?[a-z])(?=.*?[0-9])(?=.*?[#?!@$%^&*-]).{6,}$/',
			'id_image' => 'required',
			'id_issued_date' => 'required',
			'id_expiry_date' => 'required',
			'credit_term'  => 'required',
			'credit_limit' => 'required',
			'contract_number' => 'required',
			'contract_expriy_date' => 'required',
			'billing_address'  => 'required',
			// 'password'=> 'required_with:password_confirmation|same:password_confirmation|
			// 			regex:/^.*(?=.{3,})(?=.*[a-zA-Z])(?=.*[0-9])(?=.*[\d\x])(?=.*[!$#%]).*$/',
            'password_confirmation' =>'required',
		]);
		if(!$validator->passes()) {
			return back()->withErrors($validator)->withInput();
		}
		$id = Customer::create([
			"name"                 => $request->first_name . " " . $request->last_name,
			"email"                => $request->email,
			"password"             => bcrypt($request->password),
			"phone_number"         => $request->phone,
			"user_type"            => "C",
			"api_token"            => str_random(60),
			"id_image"  		   => $request->id_image ? MediaLib::getFileNameFromInput('id_image') : '',
			"id_issued_date"       => formatDateBack($request->id_issued_date),
			"id_expiry_date"       => formatDateBack($request->id_expiry_date),
			"credit_term"          => $request->credit_term,
			"credit_limit"         => $request->credit_limit,
			"contract_number"      => $request->contract_number,
			"contract_expriy_date" => formatDateBack($request->contract_expriy_date),
			"billing_address"      => $request->billing_address,
		])->id;
		
		$customer              			= Customer::find($id);
		$customer->first_name  			= $request->first_name;
		$customer->last_name   			= $request->last_name;
		$customer->address     			= $request->address;
		$customer->mobno       			= $request->phone;
		$customer->gender      			= $request->gender;
		$customer->customer_no 			= $request->customer_no;
		
		$customer->save();

		return redirect()->route("customers.index")->with('success', 'This Customer has Created Successfully!');
	}

	public function ajax_store(Request $request)
    {
		$v = Validator::make($request->all(), [
			'first_name' => 'required',
			'last_name' => 'required',
			'email' => 'unique:customers|email',
			'phone' => 'numeric|unique',
		]);

		if ($v->fails())
		{
			$d = 0;
		} else {
			$id = Customer::create([
				"name" => $request->first_name . " " . $request->last_name,
				"email" => $request->email,
				"password" => bcrypt("password"),
				"phone_number" => $request->phone,
				"user_type" => "C",
				"api_token" => str_random(60),
			])->id;

			$customer = Customer::find($id);
			$customer->first_name = $request->first_name;
			$customer->last_name = $request->last_name;
			$customer->address = $request->address;
			$customer->mobno = $request->phone;
			$customer->gender = $request->gender;
			$customer->save();

		}

		return $d;

	}

	public function destroy(Request $request)
    {
		// Customer::find($request->id)->get_detail()->delete();
		Customer::find($request->id)->customer_datas()->delete();
		Customer::find($request->id)->delete();

		return redirect()->route('customers.index')->with('success', 'This Customer has Deleted Successfully!');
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
            'phone' => 'numeric|unique:customers,phone_number,' . $request->id,
            'gender' => 'required',
			'customer_no'=>['required',new UniqueCustomerNoEdit],
			'id_image' => 'required',
			'id_issued_date' => 'required',
			'id_expiry_date' => 'required',
			'credit_term'  => 'required',
			'credit_limit' => 'required',
			'contract_number' => 'required',
			'contract_expriy_date' => 'required',
			'billing_address'  => 'required',
        ]);
		$customer = Customer::whereId($request->id)->first();
		$customer->update([
			"name"                 => $request->first_name . " " . $request->last_name,
			"email"                => $request->email,
			"phone_number"         => $request->phone,
			"id_image"  		   => $request->id_image ? MediaLib::getFileNameFromInput('id_image') : '',
			"id_issued_date"       => formatDateBack($request->id_issued_date),
			"id_expiry_date"       => formatDateBack($request->id_expiry_date),
			"credit_term"          => $request->credit_term,
			"credit_limit"         => $request->credit_limit,
			"contract_number"      => $request->contract_number,
			"contract_expriy_date" => formatDateBack($request->contract_expriy_date),
			"billing_address"      => $request->billing_address,
		]);
		$customer->first_name           = $request->first_name;
		$customer->last_name            = $request->last_name;
		$customer->address              = $request->address;
		$customer->mobno                = $request->phone;
		$customer->gender               = $request->gender;
		$customer->customer_no          = $request->customer_no;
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
			$meta = CustomerMeta::whereCustomer_id($request->id'))->first();
			$meta->first_name = $request->first_name;
			$meta->last_name = $request->last_name;
			$meta->address = $request->address;
			$meta->phone = $request->phone;
			$meta->save();
		*/
		return redirect()->route("customers.index")->with('success', 'This Customer has Updated Successfully!');;
	}

    public function listAll()
    {
        $customers=Customer::all()->where('is_approve', 1)->map(function ($customer)
        {
            return [
                'id' => $customer->id,
                'name' => $customer->name
            ];
        });

        return $this->ok($customers ?? []);
	}
	
	public function approve(Request $request, $id)
    {
        try {
            DB::beginTransaction();

            $data = Customer::findOrFail($id);
			
            $data->update($request->only('is_approve') + [
				'approved_by' => auth()->user()->id
			]);

            DB::commit();
            return redirect()->route('customers.index')->with('success', 'This Customer has Approved!');
        } catch (\Exception $e) {
            DB::rollBack();
            return self::fail($e->getMessage(), 500);
        }
    }

    public function password_change(Request $request) {
        $validator = Validator::make($request->all(), [
			// 'password' => 'required_with:password_confirmation|same:password_confirmation|
			// 			regex:/^(?=.*?[A-Z])(?=.*?[a-z])(?=.*?[0-9])(?=.*?[#?!@$%^&*-]).{6,}$/',
						// regex:/[a-z]/|regex:/[A-Z]/|regex:/[0-9]/|regex:/[@$!%*#?&]/',
			'password' => 'required|string|min:8|confirmed|regex:/^(?=.*?[A-Z])(?=.*?[a-z])(?=.*?[0-9])(?=.*?[#?!@$%^&*-]).{6,}$/',
            'password_confirmation' =>'required'
        ]);

        if ($validator->passes()) {
            $user = Customer::find($request->customer_id);
            $user->password = bcrypt($request->password);
            $user->save();
            return response()->json(['success'=>'Added new records.']);
        } else {
            return response()->json(['error'=>$validator->errors()->all()]);

        }
    }
}