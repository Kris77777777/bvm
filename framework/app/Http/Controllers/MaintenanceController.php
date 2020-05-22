<?php

namespace App\Http\Controllers;

use App\Model\Maintenance;
use App\Model\MaintenanceType;
use App\Model\MaintenanceVendor;
use App\Model\VehicleModel;
use App\Model\Vendor;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MaintenanceController extends Controller
{
    public function index()
    {
//        $data = Maintenance::with('vehicle', 'maintenance_vendors.maintenance_vendor_files')->orderBy(request('order') ?? 'created_at', request('sort') ?? 'desc')
//                            ->paginate(request('limit') ?? 15);

        $only_columns = ['vehicles.license_plate'];

        $order = in_array(request('order'), $only_columns) ? request('order') : 'vehicles.created_at';
        $data=Maintenance::select('*', 'maintenances.id as id')
            ->join('vehicles', 'vehicles.id', 'maintenances.vehicle_id')
            ->with('vehicle','maintenance_vendors.maintenance_vendor_files')
            ->when(filled(request('search')), function ($q) {
                $q->whereHas('vehicle', function ($query) {

                    $query->where('license_plate','LIKE', '%' . request()->get('search') . '%');

                });
            })
            ->orderBy($order, request('sort') ?? 'desc')
            ->paginate(15);

//        $data=Maintenance::with('vehicle','maintenance_vendors.maintenance_vendor_files')
//            ->when(filled(request('search')), function ($q) {
//
//                $q->whereHas('vehicle', function ($query) {
//
//                    $query->where('license_plate','LIKE', '%' . request()->get('search') . '%');
//
//                });
//            })->orderBy($order, request('sort') ?? 'desc')
//
//            ->paginate(request('limit') ?? 15);

        return view('maintenance.index', compact('data'));
    }

    public function create()
    {
        $vehicles = VehicleModel::all('id', 'license_plate');

        $vendors = Vendor::all('id', 'name');

        $maintenance_types = MaintenanceType::all('id', 'name');

        return view('maintenance.create', compact('vendors', 'vehicles', 'maintenance_types'));
    }

    public function store(Request $request)
    {
        DB::beginTransaction();
        if($maintenance = Maintenance::withTrashed()->where('id', $request->maintenance_id)->whereDate('deleted_at', now()->format('Y-m-d'))->first()) {
            $maintenance->update([
                'vehicle_id' => $request->vehicle_id,
                'km_reading'=> $request->km_reading,
                'request_date'=>$request->request_date->format('Y-m-d'),
                'truck_broken_date' => $request->truck_broken_date->format('Y-m-d'),
                'full_payment_date'=>$request->full_payment_date->format('Y-m-d'),
                'completed_date' =>$request->completed_date->format('Y-m-d'),
                'note'=>$request->note,
                'deleted_at' => null]);
        } else {
            Maintenance::create([
                'vehicle_id'=>$request->vehicle_id,
                'km_reading'=>$request->km_reading,
                'request_date'=>$request->request_date->format('Y-m-d'),
                'truck_broken_date'=>$request->truck_broken_date->format('Y-m-d'),
                'full_payment_date'=>$request->full_payment_date->format('Y-m-d'),
                'completed_date'=>$request->completed_date->format('Y-m-d'),
                'note'=>$request->note]);
        }

        DB::commit();

        return redirect()->to('/maintenance');
    }

    public function edit($id)
    {
        $data = Maintenance::findOrFail($id);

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

        $vehicles = VehicleModel::all('id', 'license_plate');

        return view('maintenance.edit', compact('data', 'maintenance_vendors', 'vendors', 'vehicles', 'maintenance_types'));
    }

    public function update($id, Request $request)
    {
        DB::beginTransaction();
        $maintenance = Maintenance::find($id);

        if(!$maintenance) back()->withInput()->withErrors('Maintenance not found');

        $maintenance->update([
                'vehicle_id'=>$request->vehicle_id,
                'km_reading'=>$request->km_reading,
                'request_date'=>$request->request_date->format('Y-m-d'),
                'truck_broken_date'=>$request->truck_broken_date->format('Y-m-d'),
                'full_payment_date'=>$request->full_payment_date->format('Y-m-d'),
                'completed_date'=>$request->completed_date->format('Y-m-d'),
                'note'=>$request->note
        ]);
        DB::commit();

        return redirect()->to('/maintenance');
    }

    public function destroy($id)
    {
        try {
            DB::beginTransaction();

            Maintenance::where('id', $id)->delete();

            DB::commit();
            return redirect()->to('/maintenance');
        } catch (Exception $e) {
            DB::rollBack();
            return back()->withErrors('Can not delete maintenance');
        }
    }
}
