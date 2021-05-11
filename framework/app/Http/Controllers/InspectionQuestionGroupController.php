<?php

namespace App\Http\Controllers;

use App\Model\InspectionQuestion;
use App\Model\InspectionQuestionGroup;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InspectionQuestionGroupController extends Controller
{
    public function index()
    {
        $only_columns = ['name'];

        $order = in_array(request('order'), $only_columns) ? request('order') : 'created_at';

        $data = InspectionQuestionGroup::whenSearch(request('name'))
                                    ->withCount('inspection_questions')
                                    ->orderBy($order ?? 'created_at', request('sort') ?? 'desc')
                                    ->paginate(request('limit') ?? 15)
                                    ->appends([
                                        'name' => request('name'),
                                        'sort' => request('sort'),
                                        'order' => request('order'),
                                    ]);

        return view('inspection-question-groups.index', compact('data'));
    }

    public function create()
    {
        return view('inspection-question-groups.create');
    }

    public function show($id)
    {
        $data = InspectionQuestionGroup::find($id);
        if(!$data) {
            return $this->showNotFound();
        }

        return view('inspection-question-groups.edit', compact('data'));
    }

    public function store(Request $request)
    {
        try{
            DB::beginTransaction();
            $request->validate([
                'name' => 'required',
                'sort' => 'numeric'
            ]);
    
            $data = InspectionQuestionGroup::create([
                'name' => $request->name,
                'sort' => $request->sort,
                'status' => 'pending'
            ]);
    
            DB::commit();

            return $this->ok($data);
        }catch(Exception $e) {
            report($e);
            return $this->fail($e->getMessage(), 500);
        }
    }

    public function update($id, Request $request)
    {
        try {
            DB::beginTransaction();
            $request->validate([
                'name' => 'required',
                'sort' => 'numeric'
            ]);

            $data = InspectionQuestionGroup::find($id);
            if(!$data) {
                return $this->showNotFound();
            }

            $data->update([
                'name' => $request->name,
                'sort' => $request->sort,
                'status' => 'pending'
            ]);

            DB::commit();
            
            return $this->ok($data);
        } catch (Exception $e) {
            report($e);
            return $this->fail($e->getMessage(), 500);
        }
    }

    public function approve(Request $request, $id)
    {
        try {
            DB::beginTransaction();

            $data = InspectionQuestionGroup::findOrFail($id);
			
            $data->update([
                'status' => 'approved',
				'approved_by' => auth()->user()->id
			]);

            DB::commit();
            return redirect()->to('/inspection-question-group')->with('success', 'This Inspection Question Group has Approved!');
        } catch (\Exception $e) {
            DB::rollBack();
            return self::fail($e->getMessage(), 500);
        }
    }

    public function destroy($id)
    {
        try {
            DB::beginTransaction();

            $data = InspectionQuestionGroup::find($id);

            if(!$data) return back()->with(['error' => 'Can not delete inspection question group']);

            if(InspectionQuestion::where('group_id', $data->id)->count()) {
                return back()->with(['error' => 'Inspection Question Group has been use, can not delete']);
            }

            $data->delete();

            DB::commit();
            return redirect()->to('/inspection-question-group')->with('success', 'This Inspection Question Group has Deleted Successfully!');
        } catch (Exception $e) {
            DB::rollBack();
            return back()->with(['error' => 'Can not delete inspection question group']);
        }
    }
}
