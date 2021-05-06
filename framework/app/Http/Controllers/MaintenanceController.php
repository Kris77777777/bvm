<?php

namespace App\Http\Controllers;

use Exception;
use App\Model\User;
use App\Core\DateLib;
use App\Model\Vendor; 
use App\Model\Maintenance;
use App\Model\VehicleModel;
use Illuminate\Http\Request;
use App\Core\NotificationLib;
use App\Model\DailyInspection;
use App\Model\MaintenanceType;
use App\Model\MaintenanceState;
use App\Model\NotificationUser;
use App\Model\MaintenanceVendor;
use App\Model\VehicleInspection;
use Illuminate\Support\Facades\DB;
use App\Model\MaintenanceInspection;

class MaintenanceController extends Controller
{
    public function index()
    {
        // dd(Maintenance::find(25));
//        $data = Maintenance::with('vehicle', 'maintenance_vendors.maintenance_vendor_files')->orderBy(request('order') ?? 'created_at', request('sort') ?? 'desc')
//                            ->paginate(request('limit') ?? 15);

        $only_columns = ['vehicles.license_plate'];

        $order = in_array(request('order'), $only_columns) ? request('order') : 'maintenances.created_at';

        $data = Maintenance::select('*', 'maintenances.id as id')
                        // ->join('vehicles', 'vehicles.id', 'maintenances.vehicle_id')
                        ->with('vehicle','maintenance_vendors.maintenance_vendor_files', 'creator')
                        ->when(filled(request('search')), function ($q) {
                            $q->whereHas('vehicle', function ($query) {

                                $query->where('license_plate','LIKE', '%' . request()->get('search') . '%');

                            });
                        })
                        ->orderBy($order, request('sort') ?? 'desc')
                        ->paginate(15)
                        ->appends([
                            'search' => request('search'),
                            'sort' => request('sort'),
                            'order' => request('order'),
                        ]);

        return view('maintenance.index', compact('data'));
    }

    public function create()
    {
        $vehicles=VehicleModel::whereHas('vehicle_inspections', function ($query) {
            $query->where('status', 'approved');
        })
            ->orwhereHas('daily_inspections', function ($query) {
            $query->where('status', 'approved');
        })->get();
        $vendors = Vendor::all('id', 'name');

        $vehicle_inspections = VehicleInspection::whereNotNull('approved_by')->doesntHave('maintenance_inspection')->get(['id', 'vehicle_id']);

        $daily_inspections = DailyInspection::whereNotNull('approved_by')->doesntHave('maintenance_inspection')->get(['id', 'vehicle_id']);

        $maintenance_types = MaintenanceType::all('id', 'name');
        $states = MaintenanceState::get();

        return view('maintenance.create', compact(
                    'vendors', 
                    'vehicles', 
                    'maintenance_types', 
                    'vehicle_inspections', 
                    'states'
                ));
    }

    public function store(Request $request)
    {
        DB::beginTransaction();
        $data = [
            'vehicle_id' => $request->vehicle_id,
//            'km_reading'=> $request->km_reading,
            'request_date'=> DateLib::getDateFromString($request->request_date),
            'truck_broken_date'=> DateLib::getDateFromString($request->truck_broken_date),
            'full_payment_date'=> DateLib::getDateFromString($request->full_payment_date),
            'completed_date'=> DateLib::getDateFromString($request->completed_date),
            'expect_completed_date'=> DateLib::getDateFromString($request->expect_completed_date),
            'note'=>$request->note
        ];

        if($maintenance = Maintenance::withTrashed()->where('id', $request->maintenance_id)->whereDate('deleted_at', now()->format('Y-m-d'))->first()) {
            $maintenance->update($data + [
                'deleted_at' => null
            ]);
        } else {
            $maintenance = Maintenance::create($data);
        }

        foreach($request->inspection_ids ?? [] as $item) {
            $data = explode('-', $item);

            MaintenanceInspection::create([
                'maintenance_id' => $maintenance->id,
                'inspection_id' => $data[1],
                'inspection_type' => $data[0] == 'DI' ? DailyInspection::class : VehicleInspection::class
            ]);
        }

        $user_ids = User::getIdsWhereHasPermission('notification', 'maintenance', auth()->user()->manager_id);
        if($user_ids->isNotEmpty()) {
            $data = [
                'title' => [
                    'en' => 'New Maintenance'
                ],
                'message' => [
                    'en' => 'New Maintenance Requested from ' . auth()->user()->name
                ]
            ];

            NotificationLib::createAndSend('user', $user_ids->toArray(), $data, 'maintenance', $maintenance->id);
        }

        DB::commit();

        return redirect()->to('/maintenance')->with('success', 'This Maintenance has Created Successfully!');
    }

    public function edit($id)
    {
        $data = Maintenance::findOrFail($id);

        $data->inspection_ids = MaintenanceInspection::where('maintenance_id', $data->id)->get()->pluck('value_id')->toArray();

        $maintenance_vendors = MaintenanceVendor::with(['maintenance_vendor_files', 'maintenance_types'])
                                ->where('maintenance_id', $id)
                                ->get(['id', 'vendor_id', 'amount', 'note', 'status'])
                                ->map(function ($item) {
                                    $item->maintenance_type_ids = $item->maintenance_types->pluck('id');
                                    unset($item->maintenance_types);
                                    return $item;
                                });

        $vendors = Vendor::all('id', 'name');

        $maintenance_types = MaintenanceType::all('id', 'name');

        $vehicle_inspections = VehicleInspection::whereNotNull('approved_by')
                                ->whereDoesntHave('maintenance_inspection', function ($q) use ($data) {
                                    $q->where('maintenance_id', '<>', $data->id);
                                })
                                ->get(['id', 'vehicle_id']);

        $daily_inspections = DailyInspection::whereNotNull('approved_by')
                                ->whereDoesntHave('maintenance_inspection', function ($q) use ($data) {
                                    $q->where('maintenance_id', '<>', $data->id);
                                })
                                ->get(['id', 'vehicle_id']);

//        $vehicles = VehicleModel::all('id', 'license_plate');
        $vehicles=VehicleModel::has('vehicle_inspections')->orHas('daily_inspections')->get();


        NotificationUser::read('maintenance', $data->id);

        return view('maintenance.edit', compact('data', 'maintenance_vendors', 'vendors', 'vehicles', 'maintenance_types', 'vehicle_inspections', 'daily_inspections'));
    }

    public function update($id, Request $request)
    {
        DB::beginTransaction();
        $maintenance = Maintenance::find($id);

        if(!$maintenance) back()->withInput()->withErrors('Maintenance not found');

        $maintenance->update([
                'vehicle_id'=>$request->vehicle_id,
//                'km_reading'=>$request->km_reading,
                'request_date'=> DateLib::getDateFromString($request->request_date),
                'truck_broken_date'=> DateLib::getDateFromString($request->truck_broken_date),
                'full_payment_date'=> DateLib::getDateFromString($request->full_payment_date),
                'completed_date'=> DateLib::getDateFromString($request->completed_date),
                'expect_completed_date'=> DateLib::getDateFromString($request->expect_completed_date),
                'note'=>$request->note
        ]);

        $maintenance_inspection_ids = [];
        foreach($request->inspection_ids ?? [] as $item) {
            $data = explode('-', $item);

            $type = $data[0] == 'DI' ? DailyInspection::class : VehicleInspection::class;
            $maintenance_inspection = MaintenanceInspection::where('maintenance_id', $maintenance->id)->where('inspection_id', $data[1])->where('inspection_type', $type)->first();

            if(!$maintenance_inspection) {
                $maintenance_inspection = MaintenanceInspection::create([
                    'maintenance_id' => $maintenance->id,
                    'inspection_id' => $data[1],
                    'inspection_type' => $type
                ]);
            }

            $maintenance_inspection_ids[] = $maintenance_inspection->id;
        }

        MaintenanceInspection::where('maintenance_id', $maintenance->id)->whereNotIn('id', $maintenance_inspection_ids)->delete();

        DB::commit();

        return redirect()->to('/maintenance')->with('success', 'This Maintenance has Updated Successfully!');
    }

    public function approve(Request $request, $id)
    {
        try {
            DB::beginTransaction();

            $data = Maintenance::findOrFail($id);
			
            $data->update($request->only('is_approve') + [
				'approved_by' => auth()->user()->id
			]);

            DB::commit();
            return redirect('/maintenance')->with('success', 'This Maintenance has Approved!');
        } catch (\Exception $e) {
            DB::rollBack();
            return self::fail($e->getMessage(), 500);
        }
    }

    public function destroy($id)
    {
        try {
            DB::beginTransaction();

            Maintenance::where('id', $id)->delete();

            DB::commit();
            return redirect()->to('/maintenance')->with('success', 'This Maintenance has Deleted Successfully!');
        } catch (Exception $e) {
            DB::rollBack();
            return back()->withErrors('Can not delete maintenance');
        }
    }
}
