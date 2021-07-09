<?php

namespace App\Http\Controllers;

use DB;
use Exception;
use App\Model\RepairIssue;
use Illuminate\Http\Request;

class RepairIssueController extends Controller
{
    public function index()
    {
        $only_columns = ['title'];

        $order = in_array(request('order'), $only_columns) ? request('order') : 'created_at';

        $data = RepairIssue::when(filled(request('title')), function ($q) {
            $q->where('title','LIKE', '%' . request('title') . '%');
        })->orderBy($order, request('sort') ?? 'desc')
            ->paginate(request('limit') ?? 15)
            ->appends([
                'title' => request('title'),
                'sort' => request('sort'),
                'order' => request('order'),
            ]);

        return view('repair_issue.index',compact('data'));
    }

    public function create()
    {
        return view('repair_issue.create');
    }

    public function store(Request $request)
    {
        try{
            $request->validate([
                'title' => 'required'
            ]);

            $repair_issue = RepairIssue::create([
                'title' => $request->title,
                'description' => $request->description ?? ''
            ]);

            return $this->ok($repair_issue);
        }catch(Exception $e) {
            return $this->fail($e->getMessage(), 500);
        }
    }

    public function edit($id)
    {
        $repair_issue = RepairIssue::find($id);
        if(!$repair_issue) {
            return $this->showNotFound();
        }

        return view('repair_issue.edit',compact('repair_issue'));
    }

    public function update(Request $request)
    {
        try{
            $request->validate([
                'title' => 'required'
            ]);

            $repair_issue = RepairIssue::find($request->id);
            if(!$repair_issue) {
                return $this->showNotFound();
            }
    
            $repair_issue->update([
                'title' => $request->title,
                'description' => $request->description ?? '',
                'status' => 'pending'
            ]);

            return $this->ok($repair_issue);
        }catch(Exception $e) {
            return $this->fail($e->getMessage(), 500);
        }
    }

    public function approve($id)
    {
        try{
            $repair_issue = RepairIssue::find($id);
            if(!$repair_issue) {
                return $this->showNotFound();
            }
    
            $repair_issue->update([
                'status' => 'approved',
                'approved_by' => auth()->user()->id
            ]);

            return redirect('/repair_issue')->with('success', 'This repair issue has been approved successfully');
        }catch(\Exception $e) {

            return back()->with('error', $e->getMessage());
        }
    }

    public function destroy()
    {
        try{
            $repair_issue = RepairIssue::find($id);
            if(!$repair_issue) {
                return $this->showNotFound();
            }
    
            $repair_issue->delete();

            return redirect('/repair_issue')->with('success', 'This repair issue was deleted successfully!');
        }catch(Exception $e) {
            return $this->fail($e->getMessage(), 500);
        }
    }
}
