<?php

namespace App\Http\Controllers;

use App\Http\Requests\Customers as CustomerRequest;
use App\Model\Customer;
use App\Model\CustomerLocation;
use App\Model\CustomerLocationDirection;
use App\Model\Direction;
use Illuminate\Http\Request;
use League\Flysystem\Exception;
use PhpParser\Node\Scalar\MagicConst\Dir;
use Validator;
use DB;
use App\Http\Resources\Customer\CustomerMobileResource as CustomerList;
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
		Customer::find($request->get('id'))->customer_datas()->delete();
		Customer::find($request->get('id'))->delete();

		return redirect()->route('customers.index');
	}

	public function edit($id) {
		$data = Customer::whereId($id)->first();
        $customerLocations=CustomerLocation::where('customer_id',$id)->get();
        return view("customers.edit", compact('data','customerLocations'));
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
		CustomerLocation::where('customer_id',$request->id)->delete();
		CustomerLocationDirection::where('customer_location_id',$request->id)->delete();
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

    public function location($id)
    {
        $customers =Customer::find($id);
        $directions=Direction::all('id','name');
        return view('customers.customerLocation',compact('customers','directions'));
    }

    public function addLocation(Request $request)
    {
        //$customer_location=CustomerLocation::create($request->only(' customer_id','latitude','longitude','address','province'));
	        $customer_location=CustomerLocation::create([
	        'customer_id'=>$request->customer_id,
            'latitude' =>$request->latitude,
            'longitude'=>$request->longitude,
            'village' =>$request->village,
            'commune'=>$request->commune,
            'district'=>$request->district,
            'province' =>$request->province,
            'home_number'=>$request->home_number
        ]);
	    $customer_location->directions()->sync($request->direction);
        return redirect()->route('customers.index');
    }

    public function editLocation($id)
    {
        $directions = Direction::all();
        $customer_location = CustomerLocation::with('customer', 'directions')->find($id);
       // dd($customer_location);
        return view('customers/editLocation',compact('customer_location','directions'));
	}

	public function updateLocation($id, Request $request)
    {
        try {
            DB::BeginTransaction();

            $customer_location=CustomerLocation::find($id);

            if(!$customer_location) {
                return redirect()->back()->withInput()->with(['error' => 'Customer not found']);
            }
            $customer_location->update($request->only('latitude', 'longitude', 'village','commune','district','province','home_number'));

            $customer_location->directions()->sync($request->direction);

            DB::commit();

            return redirect('customers/'.$request->customer_id.'/edit');
        } catch (Exception $e) {
            DB::rollback();
            return redirect()->back()->withInput()->with(['error' => $e->getMessage()]);
        }
	}
	public function destroyLocation($id,Request $request){
        try {
            DB::BeginTransaction();

            $customer_location=CustomerLocation::find($id);

            if(!$customer_location) {
                return redirect()->back()->withInput()->with(['error' => 'Customer not found']);
            }
            $customer_location->delete();
            CustomerLocationDirection::where('customer_location_id',$id)->delete();
            DB::commit();
            return redirect('customers/'.$request->customer_id.'/edit');
        } catch (Exception $e) {
            DB::rollback();
            return redirect()->back()->withInput()->with(['error' => $e->getMessage()]);
        }
	}
	public function direction(){
	    $directions=Direction::all();
	    return view('customers.customerDirectionListing',compact('directions'));
    }
    public function createDirection(){
	    return view('customers.direction');
    }
    public function addDirection(Request $request){
	    try{
         Direction::create(['name'=>$request->name,'description'=>$request->description]);
            return redirect('customers/direction');
	    }catch (Exception $exception){
            report($exception);
        }
	}
	public function editDirection($id){
	    $direction=Direction::where('id',$id)->first();
	    return view('customers.editDirection',compact('direction'));
    }
    public function updateDirection(Request $request){
        try {
            DB::BeginTransaction();

            $customer_direction=Direction::find($request->id);

            if(!$customer_direction) {
                return redirect()->back()->withInput()->with(['error' => 'Customer not found']);
            }
            $customer_direction->update($request->only( 'name', 'description'));

            DB::commit();

            return redirect('customers/direction');
        } catch (Exception $e) {
            DB::rollback();
            return redirect()->back()->withInput()->with(['error' => $e->getMessage()]);
        }
    }
	public function destroyDirection(Request $request){
	    Direction::where('id',$request->id)->delete();
        return redirect('customers/direction');
    }
    public function listAll(){
        $customers=Customer::all()->map(function ($customer) {
            return [
                'id' => $customer->id,
                'name' => $customer->name
            ];
        });
        if(!$customers){
            return $this->fail();
        }

        if($customers){
            return $this->ok($customers);
        }
    }
    public function listLocations(Request $request){
        $location=CustomerLocation::where('customer_id',15);
        if(!$location){
            return $this->fail();
        }
        if(!$location){
            return $this->ok($location);
        }
    }
}