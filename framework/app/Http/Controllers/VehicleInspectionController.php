<?php

namespace App\Http\Controllers;

use Exception;
use App\Model\User;
use App\Model\VehicleModel;
use Illuminate\Http\Request;
use App\Core\NotificationLib;
use App\Model\NotificationUser;
use App\Model\VehicleInspection;
use Illuminate\Support\Facades\DB;
use App\Model\InspectionQuestionGroup;
use Illuminate\Support\Facades\Session;
use App\Model\VehicleInspectionQuestion;
use App\Http\Requests\Inspection\StoreInspectionRequest;

class VehicleInspectionController extends Controller
{
    public function index()
    {
        $only_columns = ['vehicles.license_plate'];
        $order = in_array(request('order'), $only_columns) ? request('order') : 'vehicle_inspections.created_at';
        $from_date = request('from_date') ?? '';
        $to_date = request('to_date') ?? '';

        $data = VehicleInspection::select('*', 'vehicle_inspections.id as id','vehicle_inspections.created_at as created_at')
            ->with('vehicle','creator', 'checker', 'approver')
            ->when(filled(request('type')), function ($q) {
                $q->where('type', request('type'));
            })
            ->when(filled($to_date), function($q) use ($from_date, $to_date) {
                $q->whereBetween('inspection_date', [$from_date." 00:00:00", $to_date." 23:59:59"]);
            })
            ->orderBy($order, request('sort') ?? 'desc')
            ->paginate(request('limit') ?? 15)
            ->appends([
                'type' => request('type'),
                'sort' => request('sort'),
                'order' => request('order'),
            ]);

        $query_string = request()->input();

        return view('vehicle-inspection.index', compact('data', 'query_string'));
    }

    public function create()
    {
        $groups = InspectionQuestionGroup::approved()->with(['inspection_questions' => function ($q) {
            $q->orderBy('sort');
        }])->orderBy('sort')->get();
        $vehicles = VehicleModel::select('id', 'model')->get();

        $groups = $groups->map(function($group){
            $group['questions'] = $group['inspection_questions'];

            return $group;
        });

        return view('vehicle-inspection.create', compact('vehicles', 'groups'));
    }

    public function show($id)
    {
        $data = VehicleInspection::find($id);
        if(!$data) {
            return $this->showNotFound();
        }

        $groups = InspectionQuestionGroup::approved()->with(['inspection_questions' => function ($q) {
            $q->orderBy('sort');
        }])->orderBy('sort')->get();
        $vehicles = VehicleModel::select('id', 'model')->get();

        $data['question_groups'] = $groups->map(function($group) use ($id){
            $vehicle_inspection_questions = VehicleInspectionQuestion::where('inspection_question_group_id', $group->id)
                        ->where('vehicle_inspection_id', $id)
                        ->get();
            $answers = array_unique($vehicle_inspection_questions->pluck('answer')->toArray());

            $group['is_all'] = '';
            if(count($answers) == 1) {
                $group['is_all'] = current($answers);
            }

            $group['questions'] = $group['inspection_questions']->map(function($question, $key) use ($vehicle_inspection_questions){
                return [
                    'id' => $question->id ?? '',
                    'name' => $question->name ?? '',
                    'answer' => $vehicle_inspection_questions[$key]->answer ?? '',
                    'note' => $vehicle_inspection_questions[$key]->note ?? ''
                ];
            });

            return $group;
        });

        return view('vehicle-inspection.edit', compact(
            'data',
            'vehicles'
        ));
    }

    public function store(StoreInspectionRequest $request)
    {
        try{
            DB::beginTransaction();
            $inspection = VehicleInspection::create([
                'type' => $request->type,
                'vehicle_id' => $request->vehicle_id,
                'inspection_date' => formatDateTimeBack($request->inspection_date) ?? null,
                'mileage' => $request->mileage,
                'note' => $request->note,
            ]);

            if($inspection) {
                foreach($request->question_groups as $group) {
                    foreach($group['questions'] as $question) {
                        VehicleInspectionQuestion::create([
                            'vehicle_inspection_id' => $inspection->id,
                            'inspection_question_group_id' => $group['id'],
                            'inspection_question_id' => $question['id'],
                            'answer' => isset($question['answer']) ? $question['answer'] : '',
                            'note' => $question['note'] ?? null
                        ]);
                    }
                }
            }

            DB::commit();

            return $this->ok($inspection);
        }catch(Exception $e) {
            report($e);
            return $this->fail($e->getMessage(), 500);
        }
    }

    public function update($id, StoreInspectionRequest $request)
    {
        DB::beginTransaction();
        try{
            $inspection = VehicleInspection::find($id);
            if(!$inspection) {
                return $this->showNotFound();
            }

            $inspection->update([
                'type' => $request->type,
                'vehicle_id' => $request->vehicle_id,
                'mileage' => $request->mileage,
                'note' => $request->note,
            ]);

            if($inspection) {
                foreach($request->question_groups as $group) {
                    VehicleInspectionQuestion::where('inspection_question_group_id', $group['id'])->delete();
                    foreach($group['questions'] as $question) {
                        VehicleInspectionQuestion::create([
                            'vehicle_inspection_id' => $inspection->id,
                            'inspection_question_group_id' => $group['id'],
                            'inspection_question_id' => $question['id'],
                            'answer' => isset($question['answer']) ? $question['answer'] : '',
                            'note' => $question['note'] ?? null
                        ]);
                    }
                }
            }

            DB::commit();

            return $this->ok($inspection);
        }catch(Exception $e) {
            report($e);
            return $this->fail($e->getMessage(), 500);
        }
    }

    public function destroy($id)
    {
        try {
            DB::beginTransaction();

            $data = VehicleInspection::find($id);

            if (!$data) {
                return $this->showNotFound();
            }
            $data->vehicle_inspection_questions()->delete();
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

    public function approve(Request $request, $id)
    {
        try {
            DB::beginTransaction();

            $data = VehicleInspection::find($id);

            if(!$data) {
                return $this->showNotFound();
            }

            $data->update([
                'is_approved' => $request->is_approved,
                'approved_by' => auth()->user()->id,
                'approved_at' => now()
            ]);

            session()->put('success', 'Vehicle inspection update approve status successfully');
            DB::commit();

            return redirect()->to('/vehicle-inspection');
        } catch (Exception $e) {
            DB::rollBack();
            return back()->with(['error' => 'Can not delete vehicle inspection']);
        }
    }
}
