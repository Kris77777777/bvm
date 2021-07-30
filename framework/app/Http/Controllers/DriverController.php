<?php

namespace App\Http\Controllers;

use DB;
use Redirect;
use Exception;
use Validator;
use Carbon\Carbon;
use App\Model\Media;
use App\Core\DateLib;
use App\Model\Driver;
use App\Core\MediaLib;
use App\Model\VehicleModel;
use Illuminate\Http\Request;
use App\Model\DriverVehicleModel;
use App\Model\DriverAdditionalInformation;
use App\Http\Requests\Driver\StoreDriverRequest;

class DriverController extends Controller
{
    public function index() 
    {
        $only_columns = ['id','name'];

        $order = in_array(request('order'), $only_columns) ? request('order') : 'created_at';

        $name = request()->name;
        $phone = request()->phone;
        $vehicle = request()->vehicle;

        $sort = request()->sort;

        $q = Driver::where('deleted_at', null)
            ->with('vehicle')
            ->when(filled($name), function ($q) use ($name) {
                $q->where('first_name','LIKE', '%' . $name . '%')
                ->orWhere('last_name','LIKE', '%' . $name . '%');
            })
            ->when(filled($phone), function ($q) use($phone) {
                $q->where('phone_number','LIKE', '%' . $phone. '%');
            })
            ->when(filled($vehicle), function ($q) use($vehicle) {
                $q->where('vehicle_id','LIKE', '%' . $vehicle . '%');
            })
            ->orderBy($order ?? created_at, request('sort') ?? 'desc');

        $index['data'] = $q->paginate(request('limit') ?? 15)
            ->appends([
                'name' => request('name'),
                'phone' => request('phone'),
                'vehicle' => request('vehicle'),
                'sort' => request('sort'),
                'order' => request('order'),
            ]);

        $vehicles = VehicleModel::select('id', 'model')->approved()->get();

		return view("drivers.index", $index, compact('vehicles'));
    }
    
    public function create()
    {
        $vehicles = VehicleModel::select('id', 'model', 'plate_number')->approved()->get();
        $types = config('license.types');

        return view('drivers.create', compact('vehicles', 'types'));
    }

    public function store(StoreDriverRequest $request)
    {
        try{
            \DB::beginTransaction();
            $driver = Driver::create([
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'vehicle_id' => $request->vehicle_id,
                'phone_number' => $request->phone_number,
                'password' => $request->password,
                'license_type' => $request->license_type,
                'license_number' => $request->license_number,
                'license_issue_date' => checkValidDate($request->license_issue_date) ? DateLib::convertDateFromString($request->license_issue_date) : null,
                'license_expiry_date' => checkValidDate($request->license_expiry_date) ? DateLib::convertDateFromString($request->license_expiry_date) : null,
                'gender' => $request->gender,
                'status' => $request->status,
            ]);

            if(filled($request->image)) {
				$driver->update([
					'image' => MediaLib::generateImageBase64($request->image)
				]);
			}

            if(filled($request->reference)) {
				$driver->update([
					'reference' => generateReference($request->reference)
				]);
            }

            if($driver) {
                if(filled($request->phone_numbers)) {
					DriverAdditionalInformation::store($request->phone_numbers, $driver->id);
                }
                
                if(filled($request->images)) {
                    Media::store($request->images, Driver::class, $driver->id);
                }

                if(filled($request->documents)) {
                    Media::store($request->documents, Driver::class, $driver->id, true);
                }
            }
            \DB::commit();

            return $this->ok($driver);
        }catch(Exception $e) {
            return $this->fail($e->getMessage());
        }
    }

    public function edit($id)
    {
        $driver = Driver::with('documents', 'images')->find($id);

        if(!$driver) {
            return $this->showNotFound();
        }
        $driver['is_pdf'] = false;
        $driver->image = asset($driver->image);
        if($driver->reference) {
            $driver->reference = asset($driver->reference);
            $ext = pathinfo($driver->reference, PATHINFO_EXTENSION);
            if($ext == 'pdf') {
                $driver['is_pdf'] = true;
            }
        }
        $vehicles = VehicleModel::select('id', 'model', 'plate_number')->approved()->get();
        $types = config('license.types');
        $driver['phone_numbers'] = DriverAdditionalInformation::where('Driver_id', $id)->where('type', 'phone')->get();

        return view('drivers.edit', compact('vehicles', 'types', 'driver'));
    }

    public function update(StoreDriverRequest $request, $id)
    {
        try{
            \DB::beginTransaction();
            $driver = Driver::find($id);
            if(!$driver) {
                return $this->fail(
                    __('validation.validate.not_found', [
                        'attribute' => 'driver'
                    ])
                );
            }

            $driver->update([
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'vehicle_id' => $request->vehicle_id,
                'phone_number' => $request->phone_number,
                'password' => $request->password,
                'license_type' => $request->license_type,
                'license_number' => $request->license_number,
                'license_issue_date' => checkValidDate($request->license_issue_date) ? DateLib::convertDateFromString($request->license_issue_date) : null,
                'license_expiry_date' => checkValidDate($request->license_expiry_date) ? DateLib::convertDateFromString($request->license_expiry_date) : null,
                'gender' => $request->gender,
                'status' => $request->status,
                'is_approved' => false
            ]);

            if(filled($request->image)) {
				$driver->update([
					'image' => MediaLib::generateImageBase64($request->image)
				]);
			}

            if(filled($request->reference)) {
				$driver->update([
					'reference' => generateReference($request->reference)
				]);
            }

            if($driver) {
                if(filled($request->phone_numbers)) {
					DriverAdditionalInformation::store($request->phone_numbers, $id, $type = 'phone');
                }
                
                if(filled($request->images)) {
                    Media::store($request->images, Driver::class, $id);
                }

                if(filled($request->documents)) {
                    Media::store($request->documents, Driver::class, $id, true);
                }
            }
            \DB::commit();

            return $this->ok($driver);
        }catch(Exception $e) {
            return $this->fail($e->getMessage());
        }
    }

    public function destroy(Request $request)
    {
        $driver = Driver::find($request->id);
        if(!$driver) {
            return $this->showNotFound();
        }

        $driver->driver_data()->delete();
        $driver->driver_additional_informations()->delete();
		$driver->delete();
		$driver->driver_vehicle()->delete();
	
		return redirect()->route('drivers.index')->with('success', 'This Driver has Deleted Successfully!');;
    }
    
    public function enable($id) {
		$driver = Driver::find($id);
		$driver->is_active = 1;
        $driver->save();
        
		return Redirect::route("drivers.index")->with('success', 'This Driver has Enabled Successfully!');
    }
    
	public function disable($id) {
		$driver = Driver::find($id);
		$driver->is_active = 0;
        $driver->save();
        
		return Redirect::route("drivers.index")->with('success', 'This Driver has Disabled Successfully!');
    }
    
    public function password_change(Request $request) 
    {
        $validator = Validator::make($request->all(), [
            'password' => 'required|string|min:8|confirmed',
            'password_confirmation' =>'required',
        ]);

        if ($validator->passes()) {
            $user = Driver::find($request->driver_id);
            $user->password = bcrypt($request->password);
            $user->save();
            return response()->json(['success'=>'Password has been changed.']);
        } else {
            return response()->json(['error'=>$validator->errors()->all()]);

        }
    }

    public function approve(Request $request, $id)
    {
        try {
            DB::beginTransaction();

            $data = Driver::find($id);

            if(!$data) {
                return $this->showNotFound();
            }

            $data->update([
                'is_approved' => $request->is_approved,
                'approved_by' => auth()->user()->id,
                'approved_at' => Carbon::now()
            ]);

            session()->put('success', 'Driver has been approved successfully');
            DB::commit();

            return redirect()->to('/drivers');
        } catch (Exception $e) {
            DB::rollBack();
            return $this->fail($e->getMessage(), 500);
        }
    }
}
