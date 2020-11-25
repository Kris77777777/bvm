<?php

namespace App\Http\Controllers;

use App\Model\DailyInspectionQuestion;
use App\Model\InspectionQuestionGroup;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DailyInspectionQuestionController extends Controller
{
    public function index()
    {
        $only_columns = ['name'];

        $order = in_array(request('order'), $only_columns) ? request('order') : 'created_at';

        $data = DailyInspectionQuestion::whenSearch(request('search'))
                                        ->orderBy($order ?? 'created_at', request('sort') ?? 'desc')
                                        ->paginate(request('limit') ?? 15)
                                        ->appends([
                                            'search' => request('search'),
                                            'sort' => request('sort'),
                                            'order' => request('order'),
                                        ]);

        return view('daily-inspection-questions.index', compact('data'));
    }

    public function create()
    {
        $groups = InspectionQuestionGroup::orderBy('sort')->get(['name', 'id']);

        return view('daily-inspection-questions.create', compact('groups'));
    }

    public function show($id)
    {
        $data = DailyInspectionQuestion::findOrFail($id);
        $groups = InspectionQuestionGroup::orderBy('sort')->get(['name', 'id']);

        return view('daily-inspection-questions.edit', compact('data', 'groups'));
    }

    public function store(Request $request)
    {
        DB::beginTransaction();
        $request->validate([
            'name' => 'required',
            'group_id' => 'required',
            'sort' => 'numeric'
        ]);

        DailyInspectionQuestion::create($request->only('name', 'group_id', 'sort'));

        DB::commit();
        return redirect()->to('/daily-inspection-question')->with('success', 'This Daily Inspection Question has Created Successfully!');
    }

    public function update($id, Request $request)
    {
        DB::beginTransaction();
        $request->validate([
            'name' => 'required',
            'group_id' => 'required',
            'sort' => 'numeric'
        ]);

        $data = DailyInspectionQuestion::findOrFail($id);

        $data->update($request->only('name', 'group_id', 'sort'));

        DB::commit();
        return redirect()->to('/daily-inspection-question')->with('success', 'This Daily Inspection Question has Updated Successfully!');
    }

    public function approve(Request $request, $id)
    {
        try {
            DB::beginTransaction();

            $data = DailyInspectionQuestion::findOrFail($id);
			
            $data->update($request->only('is_approve') + [
				'approved_by' => auth()->user()->id
			]);

            DB::commit();
            return redirect()->to('/daily-inspection-question')->with('success', 'This Daily Inspection Question has Approved!');
        } catch (\Exception $e) {
            DB::rollBack();
            return self::fail($e->getMessage(), 500);
        }
    }

    public function destroy($id)
    {
        try {
            DB::beginTransaction();

            $data = DailyInspectionQuestion::find($id);

            if (!$data) return back()->with(['error' => 'Can not delete daily inspection question']);

            $data->delete();

            DB::commit();
            return redirect()->to('/daily-inspection-question')->with('success', 'This Daily Inspection Question has Deleted Successfully!');
        } catch (Exception $e) {
            DB::rollBack();
            return back()->with(['error' => 'Can not delete daily inspection question']);
        }
    }
}
