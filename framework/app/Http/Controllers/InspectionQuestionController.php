<?php

namespace App\Http\Controllers;

use Exception;
use App\Model\User;
use Illuminate\Http\Request;
use App\Model\InspectionQuestion;
use Illuminate\Support\Facades\DB;
use App\Model\InspectionQuestionGroup;

class InspectionQuestionController extends Controller
{
    public function index()
    {
        $only_columns = ['name'];

        $order = in_array(request('order'), $only_columns) ? request('order') : 'created_at';
        $approved_by = request('approved_by') ?? '';
        $name = request('name') ?? '';
        $question_group = request('question_group') ?? '';

        $data = InspectionQuestion::when(filled($approved_by), function($q) use ($approved_by){
                                        $q->where('approved_by', $approved_by);
                                    })
                                    ->when(filled($question_group), function($q) use ($question_group){
                                        $q->where('group_id', $question_group);
                                    })
                                    ->when(filled($name), function ($q) use ($name) {
                                        $q->where('name','LIKE', '%' . $name . '%');
                                    })
                                    ->orderBy($order ?? 'created_at', request('sort') ?? 'desc')
                                    ->paginate(request('limit') ?? 15)
                                    ->appends([
                                        'name' => request('name'),
                                        'question_group' => request('question_group'),
                                        'approved_by' => request('approved_by'),
                                        'sort' => request('sort'),
                                        'order' => request('order'),
                                    ]);
        $groups = InspectionQuestionGroup::approved()->orderBy('sort')->get(['name', 'id']);
        $users = User::get();
                                    
        return view('inspection-questions.index', compact('data', 'groups', 'users'));
    }

    public function create()
    {
        $groups = InspectionQuestionGroup::approved()->orderBy('sort')->get(['name', 'id']);

        return view('inspection-questions.create', compact('groups'));
    }

    public function show($id)
    {
        $data = InspectionQuestion::with('group')->findOrFail($id);

        $groups = InspectionQuestionGroup::approved()->orderBy('sort')->get(['name', 'id']);

        return view('inspection-questions.edit', compact('groups', 'data'));
    }

    public function store(Request $request)
    {
        try{
            DB::beginTransaction();
            $request->validate([
                'name' => 'required',
                'group_id' => 'required',
                'sort' => 'numeric'
            ]);
    
            $data = InspectionQuestion::create($request->only('name', 'group_id', 'sort'));
    
            DB::commit();

            return $this->ok($data);
        }catch(Exception $e) {
            report($e);
            return $this->fail($e->getMessage(), 500);
        }
    }

    public function update($id, Request $request)
    {
        try{
            DB::beginTransaction();
            $request->validate([
                'name' => 'required',
                'group_id' => 'required',
                'sort' => 'numeric'
            ]);

            $data = InspectionQuestion::find($id);
            if(!$data) {
                return $this->showNotFound();
            }
    
            $data->update($request->only('name', 'group_id', 'sort'));

            $data->update([
                'is_approve' => false
            ]);
    
            DB::commit();

            return $this->ok($data);
        }catch(Exception $e) {
            report($e);
            return $this->fail($e->getMessage(), 500);
        }
    }

    public function approve(Request $request, $id)
    {
        try {
            DB::beginTransaction();

            $data = InspectionQuestion::findOrFail($id);
			
            $data->update($request->only('is_approve') + [
				'approved_by' => auth()->user()->id
			]);

            DB::commit();
            return redirect()->to('/inspection-question')->with('success', 'This Inspection Question has Approved!');
        } catch (\Exception $e) {
            DB::rollBack();
            return self::fail($e->getMessage(), 500);
        }
    }

    public function destroy($id)
    {
        try {
            DB::beginTransaction();

            $data = InspectionQuestion::find($id);

            if(!$data) return back()->with(['error' => 'Can not delete inspection question']);

            $data->delete();

            DB::commit();
            return redirect()->to('/inspection-question')->with('success', 'This Inspection Question has Deleted Successfully!');
        } catch (Exception $e) {
            DB::rollBack();
            return back()->with(['error' => 'Can not delete inspection question']);
        }
    }
}
