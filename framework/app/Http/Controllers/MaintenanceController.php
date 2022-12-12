<?php

namespace App\Http\Controllers;

use Exception;
use App\Model\User;
use App\Core\DateLib;
use App\Model\Vendor; 
use App\Model\Maintenance;
use App\Model\RepairIssue;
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
        $only_columns = ['vehicles.plate_number'];

        $order = in_array(request('order'), $only_columns) ? request('order') : 'maintenances.created_at';
        $from_date = request('from_date') ?? '';
        $to_date = request('to_date') ?? '';

        $data = Maintenance::select('*', 'maintenances.id as id')
                        ->with('vehicle','approver', 'state', 'creator', 'repair_issue')
                        ->when(filled(request('plate_number')), function ($q) {
                            $q->whereHas('vehicle', function ($query) {
                                $query->where('plate_number','LIKE', '%' . request()->get('plate_number') . '%');
                            });
                        })
                        ->when(filled($to_date), function($q) use ($from_date, $to_date){
                            $q->whereBetween('request_date', [$from_date." 00:00:00", $to_date." 23:59:59"]);
                        })
                        ->orderBy($order, request('sort') ?? 'desc')
                        ->paginate(15)
                        ->appends([
                            'plate_number' => request('plate_number'),
                            'from_date' => $from_date,
                            'to_date' => $to_date,
                            'sort' => request('sort'),
                            'order' => request('order'),
                        ]);
        $query_string = request()->input();

        return view('maintenance.index', compact('data', 'query_string'));
    }

    public function create()
    {
        $vehicles = VehicleModel::approved()->notUnderMaintenance()->get();
        $vendors = Vendor::approved()->get();
        $repair_issues = RepairIssue::approved()->get();
        $states = MaintenanceState::get();

        return view('maintenance.create', compact(
                    'vendors', 
                    'vehicles',
                    'repair_issues',
                    'states'
                ));
    }

    public function store(Request $request)
    {
        try{
            DB::beginTransaction();
            $data = Maintenance::create([
                'vehicle_id' => $request->vehicle_id,
                'state_id'=> $request->state_id,
                'repair_issue_id' => $request->repair_issue_id,
                'request_date' => checkValidDate($request->request_date) ? DateLib::convertDateFromString($request->request_date) : null,
                'truck_broken_date'=> checkValidDate($request->truck_broken_date) ? DateLib::convertDateFromString($request->truck_broken_date) : null,
                'description' => $request->description
            ]);
    
            if(filled($request->maintenance_vendors)) {
                foreach($request->maintenance_vendors as $item) {
                    MaintenanceVendor::create([
                        'vendor_id' => $item['vendor_id'], 
                        'maintenance_id' => $data->id,
                        'unit_cost' => $item['unit_cost'], 
                        'number_of_unit' => $item['number_of_unit'],
                        'note' => $item['note'], 
                        'total_amount' => $item['total_amount'],
                        'reference' => $item['reference'] ? generateReference($item['reference']) : null
                    ]);
                }
            }
    
            DB::commit();
            return $this->ok($data);
        }catch(\Exception $e) {
            return $this->fail($e->getMessage());
        }

    }

    public function edit($id)
    {
        $data = Maintenance::with('maintenance_vendors')->find($id);
        if(!$data) return $this->showNotFound();

        $vehicles = VehicleModel::approved()->notUnderMaintenance($data->vehicle_id)->get();
        $vendors = Vendor::approved()->get();
        $repair_issues = RepairIssue::approved()->get();
        $states = MaintenanceState::get();

        return view('maintenance.edit', compact('data', 
            'vendors', 
            'vehicles', 
            'states',
            'repair_issues'));
    }

    public function update(Request $request)
    {
        try{
            \DB::beginTransaction();
            $maintenance = Maintenance::find($request->id);

            if(!$maintenance) return $this->showNotFound();

            $maintenance->update([
                'vehicle_id' => $request->vehicle_id,
                'state_id'=> $request->state_id,
                'repair_issue_id' => $request->repair_issue_id,
                'request_date' => checkValidDate($request->request_date) ? DateLib::convertDateFromString($request->request_date) : null,
                'truck_broken_date'=> checkValidDate($request->truck_broken_date) ? DateLib::convertDateFromString($request->truck_broken_date) : null,
                'description' => $request->description
            ]);

            if(filled($request->maintenance_vendors)) {
                MaintenanceVendor::where('maintenance_id', $maintenance->id)->delete();                
                foreach($request->maintenance_vendors as $item) {
                    MaintenanceVendor::create([
                        'vendor_id' => $item['vendor_id'], 
                        'maintenance_id' => $maintenance->id,
                        'unit_cost' => $item['unit_cost'], 
                        'number_of_unit' => $item['number_of_unit'],
                        'note' => $item['note'], 
                        'total_amount' => $item['total_amount'],
                        'reference' => $item['reference'] ? generateReference($item['reference']) : null
                    ]);
                }
            }

            \DB::commit();

            return $this->ok($maintenance);
        }catch(\Exception $e) {
            return $this->fail($e->getMessage());
        }

        return redirect()->to('/maintenance')->with('success', 'This Maintenance has Updated Successfully!');
    }

    public function approve(Request $request, $id)
    {
        try {
            \DB::beginTransaction();

            $data = Maintenance::findOrFail($id);
			
            $data->update([
                'status' => 'approved',
                'approved_by' => auth()->user()->id
            ]);

            \DB::commit();
            return redirect('/maintenance')->with('success', 'This Maintenance has been Approved successfull');
        } catch (\Exception $e) {
            \DB::rollBack();
            return self::fail($e->getMessage(), 500);
        }
    }

    public function destroy($id)
    {
        try {
            \DB::beginTransaction();

            Maintenance::where('id', $id)->delete();

            MaintenanceVendor::where('maintenance_id', $id)->delete();

            \DB::commit();
            return redirect()->to('/maintenance')->with('success', 'This Maintenance has Deleted Successfully!');
        } catch (\Exception $e) {
            \DB::rollBack();
            return back()->withErrors('Can not delete maintenance');
        }
    }
}
