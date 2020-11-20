<?php

namespace App\Http\Controllers;

use App\Model\InspectionQuestion;
use App\Model\InspectionQuestionGroup;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InspectionQuestionController extends Controller
{
    public function index()
    {
        $only_columns = ['name'];

        $order = in_array(request('order'), $only_columns) ? request('order') : 'created_at';

        $data = InspectionQuestion::whenSearch(request('search'))
                                    ->orderBy($order ?? 'created_at', request('sort') ?? 'desc')
                                    ->paginate(request('limit') ?? 15)
                                    ->appends([
                                        'search' => request('search'),
                                        'sort' => request('sort'),
                                        'order' => request('order'),
                                    ]);

        return view('inspection-questions.index', compact('data'));
    }

    public function create()
    {
        $groups = InspectionQuestionGroup::orderBy('sort')->get(['name', 'id']);

        return view('inspection-questions.create', compact('groups'));
    }

    public function show($id)
    {
        $data = InspectionQuestion::with('group')->findOrFail($id);

        $groups = InspectionQuestionGroup::orderBy('sort')->get(['name', 'id']);

        return view('inspection-questions.edit', compact('groups', 'data'));
    }

    public function store(Request $request)
    {
        DB::beginTransaction();
        $request->validate([
            'name' => 'required',
            'group_id' => 'required',
            'sort' => 'numeric'
        ], [
            'group_id.required' => 'The group field is required.'
        ]);

        InspectionQuestion::create($request->only('name', 'group_id', 'sort'));

        DB::commit();
        return redirect()->to('/inspection-question')->with('success', 'This Inspection Question has Created Successfully!');
    }

    public function update($id, Request $request)
    {
        DB::beginTransaction();
        $request->validate([
            'name' => 'required',
            'group_id' => 'required',
            'sort' => 'numeric'
        ], [
            'group_id.required' => 'The group field is required.'
        ]);

        $data = InspectionQuestion::findOrFail($id);

        $data->update($request->only('name', 'group_id', 'sort'));

        DB::commit();
        return redirect()->to('/inspection-question')->with('success', 'This Inspection Question has Updated Successfully!');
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
