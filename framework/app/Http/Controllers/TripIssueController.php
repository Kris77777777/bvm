<?php

namespace App\Http\Controllers;

use App\Core\MediaLib;
use App\Http\Requests\TripIssueRequest;
use App\Model\TripIssue;
use Illuminate\Http\Request;
use League\Flysystem\Exception;

class TripIssueController extends Controller
{
 public function index(){

     $only_columns = ['name'];

     $order = in_array(request('order'), $only_columns) ? request('order') : 'created_at';

     $data = TripIssue::when(filled(request('name')), function ($q) {
                 $q->where('name','LIKE', '%' . request('name') . '%');
            })->orderBy($order, request('sort') ?? 'desc')
            ->paginate(request('limit') ?? 15)
            ->appends([
                'name' => request('search'),
                'sort' => request('sort'),
                'order' => request('order'),
            ]);

     return view('trip_issue.index',compact('data'));
 }
    public function create()
    {
        return view('trip_issue.create');
    }

    public function store(TripIssueRequest $request)
    {
        try {
            $trip_issue = TripIssue::create([
                'name' => $request->name,
                'description' => $request->description
            ]);

            if(filled($request->image)) {
                $trip_issue->update([
                    'icon' => MediaLib::generateImageBase64($request->image)
                ]);
            }

            return $this->ok($trip_issue);
        }catch (Exception $e){
            return $this->fail($e->getMessage(), 500);
        }

    }

    public function edit($id)
    {
        $trip_issue = TripIssue::where('id', $id)->first();
        if(!$trip_issue) {
            return $this->showNotFound();
        }
        $trip_issue->icon = $trip_issue->icon ? asset($trip_issue->icon) : '';

        return view('trip_issue.edit', compact('trip_issue'));
    }

    public function update(TripIssueRequest $request)
    {
        try{
            $trip_issue = TripIssue::find($request->id);
            if(!$trip_issue) {
                return $this->showNotFound();
            }

            $trip_issue->update([
                'name' => $request->name,
                'description' => $request->description
            ]);

            if(filled($request->image)) {
                $trip_issue->update([
                    'icon' => MediaLib::generateImageBase64($request->image)
                ]);
            }

            return $this->ok($trip_issue);
        }catch (Exception $e){
            return $this->fail($e->getMessage(), 500);
        }
    }

    public function destroy($id){
        try {
            $trip_issue = TripIssue::whereStatus('pending')->find($id);
            if(!$trip_issue) {
                return $this->showNotFound();
            }

            // if ($trip_issue->count('')) {
            //     return back()->with(['error' => 'Sorry, this trip issue is used.']);
            // }

            $trip_issue->delete();

            return redirect('/trip_issue');
        } catch (Exception $exception) {
            return $this->fail($e->getMessage(), 500);
        }
    }

    public function approve($id){
        try {
            $trip_issue = TripIssue::find($id);
            if(!$trip_issue) {
                return $this->showNotFound();
            }

            $trip_issue->update([
                'status' => 'approved',
                'approved_by' => auth()->user()->id
            ]);

            return redirect('/trip_issue');
        } catch (Exception $exception) {
            return $this->fail($e->getMessage(), 500);
        }
    }
}
