<?php

namespace App\Http\Controllers;

use App\Model\VehicleInspection;
use App\Model\InspectionQuestionGroup;
use App\Model\VehicleInspectionQuestion;
use App\Model\VehicleModel;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use App\Core\NotificationLib;
use App\Model\NotificationUser;
use App\Model\User;

class VehicleInspectionController extends Controller
{
    public function index()
    {
        $only_columns = ['vehicles.license_plate'];
        $order = in_array(request('order'), $only_columns) ? request('order') : 'vehicle_inspections.created_at';
        $data = VehicleInspection::select('*', 'vehicle_inspections.id as id','vehicle_inspections.created_at as created_at')
            ->join('vehicles','vehicles.id', 'vehicle_inspections.vehicle_id')
            ->with('vehicle','creator', 'checker', 'approver')
            ->when(filled(request('search')), function ($q) {
                $q->whereHas('vehicle', function ($q) {

                    $q->where('license_plate', 'LIKE', '%' . request('search') . '%');
                });
            })->orderBy($order, request('sort') ?? 'desc')
            ->paginate(request('limit') ?? 15)
            ->appends([
                'search' => request('search'),
                'sort' => request('sort'),
                'order' => request('order'),
            ]);
//        $data = VehicleInspection::select('*', 'vehicle_inspections.id as :select('*', 'vehicle_inspections.id as id')
//            ->join('vehicles', 'vehicles.id', 'vehicle_inspections.id')
//            ->with('vehicle', 'creator', 'checker', 'approver')
//            ->when(filled(request('search')), function ($q) {
//                $q->whereHas('vehicle', function ($q) {
//
//                    $q->where('license_plate', 'LIKE', '%' . request('search') . '%');
//                });
//
//            })->orderBy($order, request('sort') ?? 'desc')
//            ->paginate(request('limit') ?? 15);
        return view('vehicle-inspection.index', compact('data'));
    }

    public function create()
    {
        $vehicles = VehicleModel::get(['license_plate', 'id']);

        $groups = InspectionQuestionGroup::with(['questions' => function ($q) {
            $q->orderBy('sort');
        }])->orderBy('sort')->get();

        return view('vehicle-inspection.create', compact('vehicles', 'groups'));
    }

    public function show($id)
    {
        $data = VehicleInspection::findOrFail($id);

        $vehicle_inspection_questions = VehicleInspectionQuestion::where('vehicle_inspection_id', $id)->get();

        $vehicles = VehicleModel::get(['license_plate', 'id']);

        $groups = InspectionQuestionGroup::with(['questions' => function ($q) {
            $q->orderBy('sort');
        }])->orderBy('sort')->get();

        NotificationUser::read('vehicle_inspection', $data->id);

        return view('vehicle-inspection.edit', compact('vehicles', 'data', 'groups', 'vehicle_inspection_questions'));
    }

    public function store(Request $request)
    {
        DB::beginTransaction();
        $request->validate([
            'vehicle_id' => 'required',
//            'registration_number' => 'required',
//            'meter_reading_outgoing' => 'required|numeric',
//            'meter_reading_incoming' => 'required|numeric',
        ], [
            'vehicle_id.required' => 'The vehicle field is required.'
        ]);

        $vehicle_inspection = VehicleInspection::create($request->only('vehicle_id',
//                'registration_number', 'meter_reading_outgoing', 'meter_reading_incoming',
                'note') + ['created_by' => auth()->user()->id]);

        if(blank($request->question_ids )){
            Session::put('warning', true);

            return  back()->withInput($request->input());
        }
        $data = [];
        if(isset($request->question_ids )) {
            foreach ($request->question_ids as $key => $question_id) {
                $data[$key] = [
                    'answer' => $question_id,
                    'note' => $request->question_notes[$key]
                ];
            }
        }

        $vehicle_inspection->questions()->sync($data);

        $user_ids = User::getIdsWhereHasPermission('notification', 'inspection', auth()->user()->manager_id);
        if($user_ids->isNotEmpty()) {
            $data = [
                'title' => [
                    'en' => 'New Vehicle Inspection'
                ],
                'message' => [
                    'en' => 'New Vehicle Inspection Requested from ' . auth()->user()->name
                ]
            ];

            NotificationLib::createAndSend('user', $user_ids->toArray(), $data, 'vehicle_inspection', $vehicle_inspection->id);
        }

        DB::commit();
        return redirect()->to('/vehicle-inspection');
    }

    public function update($id, Request $request)
    {
        DB::beginTransaction();
        $request->validate([
            'vehicle_id' => 'required',
//            'registration_number' => 'required',
//            'meter_reading_outgoing' => 'required|numeric',
//            'meter_reading_incoming' => 'required|numeric',
        ], [
            'vehicle_id.required' => 'The vehicle field is required.'
        ]);

        $vehicle_inspection = VehicleInspection::whereNull('checked_by')->whereNull('approved_by')->findOrFail($id);

        $vehicle_inspection->update($request->only('vehicle_id',
//            'registration_number', 'meter_reading_outgoing', 'meter_reading_incoming',
            'note'));

        $data = [];
        if(isset($request->question_ids )){
            foreach ($request->question_ids as $key => $question_id) {
                $data[$key] = [
                    'answer' => $question_id,
                    'note' => $request->question_notes[$key]
                ];
            }
        }

        $vehicle_inspection->questions()->sync($data);

        DB::commit();
        return redirect()->to('/vehicle-inspection');
    }

    public function destroy($id)
    {
        try {
            DB::beginTransaction();

            $data = VehicleInspection::find($id);

            if (!$data) return back()->with(['error' => 'Vehicle inspection not found.']);

            $data->delete();

            DB::commit();
            return redirect()->to('/vehicle-inspection');
        } catch (Exception $e) {
            DB::rollBack();
            return back()->with(['error' => 'Can not delete vehicle inspection']);
        }
    }

    public function checked($id)
    {
        try {
            DB::beginTransaction();

            $data = VehicleInspection::whereNull('checked_by')->find($id);

            if (!$data) return back()->with(['error' => 'Vehicle inspection not found.']);

            $data->update([
                'status' => 'checked',
                'checked_by' => auth()->user()->id,
                'checked_at' => now()
            ]);

            session()->put('success', 'Vehicle inspection update status successfully');
            DB::commit();
            return redirect()->to('/vehicle-inspection/' . $id . '/edit');
        } catch (Exception $e) {
            DB::rollBack();
            return back()->with(['error' => 'Can not delete vehicle inspection']);
        }
    }

    public function approve($id)
    {
        try {
            DB::beginTransaction();

            $data = VehicleInspection::whereNull('approved_by')->find($id);

            if (!$data) return back()->with(['error' => 'Vehicle inspection not found.']);

            $data->update([
                'status' => 'approved',
                'approved_by' => auth()->user()->id,
                'approved_at' => now()
            ]);

            session()->put('success', 'Vehicle inspection update status successfully');
            DB::commit();
            return redirect()->to('/vehicle-inspection/' . $id . '/edit');
        } catch (Exception $e) {
            DB::rollBack();
            return back()->with(['error' => 'Can not delete vehicle inspection']);
        }
    }
}
