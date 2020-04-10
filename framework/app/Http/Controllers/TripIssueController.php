<?php

namespace App\Http\Controllers;

use App\Http\Requests\TripIssueRequest;
use App\Model\TripIssue;
use Illuminate\Http\Request;
use League\Flysystem\Exception;

class TripIssueController extends Controller
{
 public function index(){
     $trip_issues=TripIssue::all();
     return view('tripIssue.index',compact('trip_issues'));
 }
    public function create()
    {
        return view('tripIssue.create');
    }

    public function store(TripIssueRequest $request)
    {
         try {
             TripIssue::create($request->only(['name', 'noted']));
             return redirect('/trip_issue');
         }catch (Exception $exception){
             report($exception);
         }

    }

    public function edit($id)
    {
        $trip_issue = TripIssue::where('id', $id)->first();
        return view('tripIssue.edit', ['trip_issue' => $trip_issue]);
    }

    public function update(TripIssueRequest $request){
        try{
            $trip_issue=TripIssue::find($request->id);
            if($trip_issue) {
                $trip_issue->update($request->only(['name','noted']));
                return redirect('/trip_issue');
            }
        }catch (Exception $exception){
            report($exception);
        }
    }
    public function destroy($id){
        try {
            TripIssue::where('id', $id)->delete();
            return redirect('/trip_issue');
        } catch (Exception $exception) {
            report($exception);
        }
    }
}
