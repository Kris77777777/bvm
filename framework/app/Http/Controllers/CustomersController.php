<?php

namespace App\Http\Controllers;

use DB;
use Validator;
use App\Model\User;
use App\Model\Media;
use App\Core\DateLib;
use App\Core\MediaLib;
use App\Model\Commune;
use App\Model\Village;
use App\Model\Customer;
use App\Model\District;
use App\Model\Province;
use App\Model\SubCustomer;
use Illuminate\Http\Request;
use App\Model\CustomerCategory;
use App\Model\CustomerLocation;
use League\Flysystem\Exception;
use App\Model\CustomerAdditionalInformation;
use App\Http\Requests\Customer\StoreCustomerRequest;

class CustomersController extends Controller {

	public function index()
    {
        $only_columns = ['name'];

        $order = in_array(request('order'), $only_columns) ? request('order') : 'created_at';

		$name = request()->name;
		$name_kh = request()->name_kh;
		$approved_by = request()->approved_by;
		$province = request()->province;
		$phone_number = request()->phone;
		$wholesaler_name = request()->wholesaler;

        $sort=request()->sort;
 
        $q = Customer::where('deleted_at', null)
            ->when(filled($name), function ($q) use ($name){
				$q->where('name','LIKE', '%' . $name . '%');

			})
            ->when(filled($name_kh), function ($q) use ($name_kh){
				$q->where('name_kh','LIKE', '%' . $name_kh . '%');

			})
			->when(filled($phone_number), function($q) use ($phone_number){
				$q->where('phone_number', 'LIKE', '%' . $phone_number . '%');
			})
			->when(filled($wholesaler_name), function($q) use ($wholesaler_name){
				$q->where('wholesaler_name', 'LIKE', '%' . $wholesaler_name . '%');
			})
			->when(filled($approved_by), function($q) use ($approved_by){
				$q->where('approved_by', $approved_by);
			})
			->when(filled($province), function($q) use ($province){
				$q->where('province_id', $province);
			})
			->orderBy($order ?? 'created_at', request('sort') ?? 'desc');

		$data['data'] = $q
			->with('province')
			->paginate(request('limit') ?? 15)
            ->appends([
				'name' => request('name'),
				'phone' => request('phone'),
				'wholesaler' => request('wholesaler'),
				'approved_by' => request('approved_by'),
				'province' => request('province'),
                'sort' => request('sort'),
                'order' => request('order'),
			]);

		$users = User::get();
		$provinces = Province::select('id', 'name')->get();

		return view("customers.index", compact('users', 'provinces'), $data);
	}

	public function create()
    {
		$provinces = Province::select('id', 'name')->get();
        $districts = District::select('id', 'name', 'province_id')->get();
        $communes = Commune::select('id', 'name', 'district_id')->get();
		$villages = Village::select('id', 'name', 'commune_id')->get();
		$last_customer_no = Customer::latest()->first();
		$categories = CustomerCategory::get();
		$wholesalers = Customer::where('customer_category_id', 1)->whereIsApprove(true)->get(); //Get only wholesaler
		
		return view("customers.create", compact(
			'provinces', 
			'districts',
			'communes',
			'villages',
			'last_customer_no',
			'categories',
			'wholesalers'
		));
	}

	public function store(StoreCustomerRequest $request)
	{
		try{
			DB::beginTransaction();
			$customer = Customer::create([
				"name"                 => $request->entity_name ? $request->entity_name : $request->first_name . " " . $request->last_name,
				"name_kh"              => $request->entity_name_kh ? $request->entity_name_kh : $request->first_name_kh . " " . $request->last_name_kh,
				"email"                => $request->email,
				"password"             => bcrypt($request->password),
				"phone_number"         => $request->phone_number,
				"customer_type"        => $request->customer_type,
				"id_issued_date"       => checkValidDate($request->id_issued_date) ? DateLib::convertDateFromString($request->id_issued_date) : null,
				"id_expiry_date"       => checkValidDate($request->id_expiry_date) ? DateLib::convertDateFromString($request->id_expiry_date) : null,
				"credit_term"          => $request->credit_term ?? 0,
				"credit_limit"         => $request->credit_limit ?? 0,
				"contract_number"      => $request->contract_number ?? null,
				"contract_expriy_date" => checkValidDate($request->contract_expriy_date) ? DateLib::convertDateFromString($request->contract_expriy_date) : null,
				"billing_address"      => $request->billing_address ?? null,
				"customer_no"		   => $request->customer_no,
				"customer_category_id" => $request->customer_category_id,
				"id_number"			   => $request->id_number,
				"id_type"			   => $request->id_type,
				"gender"			   => $request->gender,
				"contract_number"	   => $request->contract_number,
				"billing_address"	   => $request->billing_address,
				"province_id"		   => $request->province_id,
				"district_id"		   => $request->district_id,
				"commune_id"		   => $request->commune_id,
				"village_id"		   => $request->village_id,
				"st_house_number"	   => $request->st_house_number,
				"represent_legal_id_date" => checkValidDate($request->represent_legal_id_date) ? DateLib::convertDateFromString($request->represent_legal_id_date) : null,
				"represent_legal_id_expiry_date" => checkValidDate($request->represent_legal_id_expiry_date) ? DateLib::convertDateFromString($request->represent_legal_id_expiry_date) : null,
				"represent_legal_id_number" => $request->represent_legal_id_number,
				"represent_legal_id_type" => $request->represent_legal_id_type,
				"representative_full_name" => $request->representative_full_name,
				"patent_number"		   => $request->patent_number,
				"registration_number"  => $request->registration_number,
				"wholesaler_id"	   => $request->wholesaler_id,
				"wholesaler_name"	   => $request->wholesaler_name,
				"customer_location_code" => $request->customer_location_code,
				"image" => $request->image ? MediaLib::generateImageBase64($request->image) : null
			]);

			if($customer) {
				if(filled($request->phone_numbers)) {
					CustomerAdditionalInformation::store($request->phone_numbers, $customer->id);
				}

				if(filled($request->emails)) {
					CustomerAdditionalInformation::store($request->emails, $customer->id);
				}

				if(filled($request->images)) {
                    Media::store($request->images, Customer::class, $customer->id);
                }

                if(filled($request->documents)) {
                    Media::store($request->documents, Customer::class, $customer->id, true);
                }
			}
	
			DB::commit();
			return $this->ok($customer);
		}catch(Exception $e) {
			return $this->fail($e->getMessage());
		}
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
		$customer = Customer::findOrFail($request->id);
		$customer->customer_datas()->delete();
		$customer->customer_additional_informations()->delete();
		Customer::find($request->id)->delete();

		return redirect()->route('customers.index')->with('success', 'This Customer has Deleted Successfully!');
	}

	public function edit($id)
    {
		$data = Customer::with('documents', 'images')->find($id);
		if(!$data) {
			return $this->showNotFound();
		}

		$sub_customers = SubCustomer::where('customer_id',$id)->get();
		$provinces = Province::select('id', 'name')->get();
        $districts = District::select('id', 'name', 'province_id')->get();
        $communes = Commune::select('id', 'name', 'district_id')->get();
		$villages = Village::select('id', 'name', 'commune_id')->get();
		$categories = CustomerCategory::get();
		$customerLocations = CustomerLocation::with('province','station','sub_customer')->where('customer_id',$id)->get();
		$wholesalers = Customer::where('customer_category_id', 1)->whereIsApprove(true)->get(); //Get only wholesaler

		if($data->customer_type == 'individual_customer'){
			$data->name = $data->name." ";
			$name = explode(' ', $data->name);
			$data['first_name'] = $name ? $name[0] : '';
			$data['last_name'] = $name ? $name[1] : '';
			
			$data->name_kh = $data->name_kh." ";
			$name_kh = explode(' ', $data->name_kh);
			$data['first_name_kh'] = $name_kh ? $name_kh[0] : '';
			$data['last_name_kh'] = $name_kh ? $name_kh[1] : '';
		}else {
			$data['entity_name'] = $data->name;
			$data['entity_name_kh'] = $data->name_kh;
		}
		$data->image = asset($data->image);
		$data['phone_numbers'] = CustomerAdditionalInformation::where('customer_id', $id)->where('type', 'phone')->get();
		$data['emails'] = CustomerAdditionalInformation::where('customer_id', $id)->where('type', 'email')->get();

        return view("customers.edit", compact(
			'data',
			'customerLocations',
			'sub_customers',
			'provinces', 
			'districts',
			'communes',
			'villages',
			'categories',
			'wholesalers'
		));
	}

	public function update(StoreCustomerRequest $request, $id)
    {
		try{
			$customer = Customer::find($id);

			if(!$customer) {
				return $this->showNotFound();
			}
	
			if(filled($request->image)) {
				$customer->update([
					'image' => MediaLib::generateImageBase64($request->image)
				]);
			}

			$result = $customer->update([
				"name"                 => $request->entity_name ? $request->entity_name : $request->first_name . " " . $request->last_name,
				"name_kh"              => $request->entity_name_kh ? $request->entity_name_kh : $request->first_name_kh . " " . $request->last_name_kh,
				"email"                => $request->email,
				"password"             => bcrypt($request->password),
				"phone_number"         => $request->phone_number,
				"customer_type"        => $request->customer_type,
				"id_issued_date"       => checkValidDate($request->id_issued_date) ? DateLib::convertDateFromString($request->id_issued_date, 'Y-m-d') : null,
				"id_expiry_date"       => checkValidDate($request->id_expiry_date) ? DateLib::convertDateFromString($request->id_expiry_date, 'Y-m-d') : null,
				"credit_term"          => $request->credit_term ?? 0,
				"credit_limit"         => $request->credit_limit ?? 0,
				"contract_number"      => $request->contract_number ?? null,
				"contract_expriy_date" => $request->contract_expriy_date ? DateLib::convertDateFromString($request->contract_expriy_date, 'Y-m-d') : null,
				"billing_address"      => $request->billing_address ?? null,
				"customer_no"		   => $request->customer_no,
				"customer_category_id" => $request->customer_category_id,
				"id_number"			   => $request->id_number,
				"id_type"			   => $request->id_type,
				"gender"			   => $request->gender,
				"contract_number"	   => $request->contract_number,
				"billing_address"	   => $request->billing_address,
				"province_id"		   => $request->province_id,
				"district_id"		   => $request->district_id,
				"commune_id"		   => $request->commune_id,
				"village_id"		   => $request->village_id,
				"st_house_number"	   => $request->st_house_number,
				"represent_legal_id_date" => checkValidDate($request->represent_legal_id_date ) ? DateLib::convertDateFromString($request->represent_legal_id_date) : null,
				"represent_legal_id_expiry_date" => checkValidDate($request->represent_legal_id_expiry_date) ? DateLib::convertDateFromString($request->represent_legal_id_expiry_date) : null,
				"represent_legal_id_number" => $request->represent_legal_id_number,
				"represent_legal_id_type" => $request->represent_legal_id_type,
				"representative_full_name" => $request->representative_full_name,
				"patent_number"		   => $request->patent_number,
				"registration_number"  => $request->registration_number,
				"wholesaler_id"	   => $request->wholesaler_id,
				"wholesaler_name"	   => $request->wholesaler_name,
				"customer_location_code" => $request->customer_location_code,
				'is_approve' => false
			]);
	
			if($result) {
				if($request->phone_numbers) {
					CustomerAdditionalInformation::store($request->phone_numbers, $id, $type = 'phone');
				}
	
				if($request->emails) {
					CustomerAdditionalInformation::store($request->emails, $id, $type = 'email');
				}

				if(filled($request->images)) {
                    Media::store($request->images, Customer::class, $id);
                }

                if(filled($request->documents)) {
                    Media::store($request->documents, Customer::class, $id, true);
                }
			}
	
			return $this->ok($result);
		}catch(Exception $e) {
			return $this->fail($e->getMessage());
		}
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