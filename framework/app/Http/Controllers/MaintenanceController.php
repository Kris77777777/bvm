<?php

namespace App\Http\Controllers;

use App\Model\Maintenance;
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
        $data = Maintenance::with('vehicle')->orderBy(request('order') ?? 'created_at', request('sort') ?? 'desc')
                            ->paginate(request('limit') ?? 15);

        return view('maintenance.index', compact('data'));
    }

    public function create()
    {
        $vehicles = VehicleModel::get(['id', 'license_plate']);

        return view('maintenance.create', compact('vendors', 'vehicles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'vehicle_id' => 'required',
            'km_reading' => 'required|numeric',
            'request_date' => 'nullable|date_format:Y-m-d',
            'truck_broken_date' => 'nullable|date_format:Y-m-d',
            'full_payment_date' => 'nullable|date_format:Y-m-d',
            'completed_date' => 'nullable|date_format:Y-m-d',
            'status' => 'nullable|in:pending,completed'
        ]);

        DB::beginTransaction();
        $maintenance = Maintenance::create($request->only('vehicle_id', 'km_reading', 'request_date', 'truck_broken_date', 'full_payment_date', 'completed_date', 'note'));
        DB::commit();

        return redirect()->to('/maintenance/'.$maintenance->id.'/edit');
    }

    public function edit($id)
    {
        $data = Maintenance::findOrFail($id);

        $maintenance_vendors = MaintenanceVendor::with('maintenance_vendor_files')
                                ->where('maintenance_id', $id)
                                ->get(['id', 'vendor_id', 'amount', 'note', 'status']);

        $vendors = Vendor::all('id', 'name');

        $vehicles = VehicleModel::get(['id', 'license_plate']);

        return view('maintenance.edit', compact('data', 'maintenance_vendors', 'vendors', 'vehicles'));
    }

    public function update($id, Request $request)
    {
        $request->validate([
            'vehicle_id' => 'required',
            'km_reading' => 'required',
            'request_date' => 'nullable|date_format:Y-m-d',
            'truck_broken_date' => 'nullable|date_format:Y-m-d',
            'full_payment_date' => 'nullable|date_format:Y-m-d',
            'completed_date' => 'nullable|date_format:Y-m-d',
            'status' => 'nullable|in:pending,completed'
        ]);

        DB::beginTransaction();
        $maintenance = Maintenance::find($id);

        if(!$maintenance) back()->withInput()->withErrors('Maintenance not found');

        $maintenance->update($request->only('vehicle_id', 'km_reading', 'request_date', 'truck_broken_date', 'full_payment_date', 'completed_date', 'note'));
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
