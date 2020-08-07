<?php

namespace App\Http\Controllers;

use App\Model\DailyInspection;
use App\Model\DailyInspectionAnswer;
use App\Model\DailyInspectionQuestion;
use App\Model\VehicleModel;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use App\Core\NotificationLib;
use App\Model\NotificationUser;
use App\Model\User;

class DailyInspectionController extends Controller
{
    public function index()
    {
        $only_columns = ['vehicles.license_plate','users.name'];

        $order = in_array(request('order'), $only_columns) ? request('order') : 'daily_inspections.created_at';

        $data=DailyInspection::select('*', 'daily_inspections.id as id','daily_inspections.created_at as created_at')
            ->join('vehicles', 'vehicles.id', 'daily_inspections.vehicle_id')
            ->join('users','users.id','daily_inspections.created_by')
            ->with('vehicle','creator','checker','approver')
        ->when(filled(request('search')), function ($q) {

                $q->whereHas('vehicle', function ($query) {

                    $query->where('license_plate','LIKE', '%' . request()->get('search') . '%');

                });
            })->orderBy($order, request('sort') ?? 'desc')

            ->paginate(request('limit') ?? 15)
            ->appends([
                'search' => request('search'),
                'sort' => request('sort'),
                'order' => request('order'),
            ]);

//        $data = DailyInspection::with('vehicle', 'creator', 'checker', 'approver')->orderBy(request('order') ?? 'created_at', request('sort') ?? 'desc')
//                                    ->paginate(request('limit') ?? 15);

        return view('daily-inspection.index', compact('data'));
    }

    public function create()
    {
        $vehicles = VehicleModel::get(['license_plate', 'id']);

        $questions = DailyInspectionQuestion::orderBy('sort')->get();

        return view('daily-inspection.create', compact('vehicles', 'questions'));
    }

    public function show($id)
    {
        $data = DailyInspection::findOrFail($id);

        $daily_inspection_answers = DailyInspectionAnswer::where('daily_inspection_id', $id)->get();

        $vehicles = VehicleModel::get(['license_plate', 'id']);

        $questions = DailyInspectionQuestion::orderBy('sort')->get();

        NotificationUser::read('daily_inspection', $data->id);

        return view('daily-inspection.edit', compact('vehicles', 'data', 'questions', 'daily_inspection_answers'));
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

        $daily_inspection = DailyInspection::create($request->only('vehicle_id',
//                'registration_number', 'meter_reading_outgoing', 'meter_reading_incoming',
                'note') + ['created_by' => auth()->user()->id]);
        if(blank($request->question_ids )){
            Session::put('warning', true);

            return  back()->withInput($request->input());
        }

        $data= [];
        if(isset($request->question_ids )) {
            foreach ($request->question_ids as $key => $question_id) {
                $data[$key] = [
                    'answer' => $question_id,
                    'note' => $request->question_notes[$key]
                ];
            }
        }
        $daily_inspection->answers()->sync($data);

        $user_ids = User::getIdsWhereHasPermission('notification', 'inspection', auth()->user()->manager_id);
        if($user_ids->isNotEmpty()) {
            $data = [
                'title' => [
                    'en' => 'New Daily Inspection'
                ],
                'message' => [
                    'en' => 'New Daily Inspection Requested from ' . auth()->user()->name
                ]
            ];

            NotificationLib::createAndSend('user', $user_ids->toArray(), $data, 'daily_inspection', $daily_inspection->id);
        }

        DB::commit();
        return redirect()->to('/daily-inspection');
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

        $daily_inspection = DailyInspection::whereNull('checked_by')->whereNull('approved_by')->findOrFail($id);

        $daily_inspection->update($request->only('vehicle_id',
//            'registration_number', 'meter_reading_outgoing', 'meter_reading_incoming',
            'note'));

        $data= [];
        foreach ($request->question_ids as $key => $question_id)
        {
            $data[$key] = [
                'answer' => $question_id,
                'note' => $request->question_notes[$key]
            ];
        }

        $daily_inspection->answers()->sync($data);

        DB::commit();
        return redirect()->to('/daily-inspection');
    }

    public function destroy($id)
    {
        try {
            DB::beginTransaction();

            $data = DailyInspection::find($id);

            if(!$data) return back()->with(['error' => 'Vehicle inspection not found.']);

            $data->delete();

            DB::commit();
            return redirect()->to('/daily-inspection/');
        } catch (Exception $e) {
            DB::rollBack();
            return back()->with(['error' => 'Can not delete daily inspection']);
        }
    }

    public function checked($id)
    {
        try {
            DB::beginTransaction();

            $data = DailyInspection::whereNull('checked_by')->find($id);

            if(!$data) return back()->with(['error' => 'Vehicle inspection not found.']);

            $data->update([
                'status' => 'checked',
                'checked_by' => auth()->user()->id,
                'checked_at' => now()
            ]);

            session()->put('success', 'Daily inspection update status successfully');
            DB::commit();
            return redirect()->to('/daily-inspection/'.$id.'/edit');
        } catch (Exception $e) {
            DB::rollBack();
            return back()->with(['error' => 'Can not delete daily inspection']);
        }
    }

    public function approve($id)
    {
        try {
            DB::beginTransaction();

            $data = DailyInspection::whereNull('approved_by')->find($id);

            if(!$data) return back()->with(['error' => 'Vehicle inspection not found.']);

            $data->update([
                'status' => 'approved',
                'approved_by' => auth()->user()->id,
                'approved_at' => now()
            ]);

            session()->put('success', 'Daily inspection update status successfully');
            DB::commit();
            return redirect()->to('/daily-inspection/'.$id.'/edit');
        } catch (Exception $e) {
            DB::rollBack();
            return back()->with(['error' => 'Can not delete daily inspection']);
        }
    }
}
