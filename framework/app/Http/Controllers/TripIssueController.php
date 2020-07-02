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
//     $data=TripIssue::orderBy('created_at', 'desc')->paginate(request('limit') ?? 15);

     $only_columns = ['name'];

     $order = in_array(request('order'), $only_columns) ? request('order') : 'created_at';

     $data=TripIssue::when(filled(request('search')), function ($q) {

                 $q->where('name','LIKE', '%' . request()->get('search') . '%');

         })->orderBy($order, request('sort') ?? 'desc')

         ->paginate(request('limit') ?? 15)
         ->appends([
             'search' => request('search'),
             'sort' => request('sort'),
             'order' => request('order'),
         ]);

     return view('tripIssue.index',compact('data'));
 }
    public function create()
    {
        return view('tripIssue.create');
    }

    public function store(TripIssueRequest $request)
    {
         try {
                 TripIssue::create([
                     'name' => $request->name,
                     'noted' => $request->noted,
                     'icon' => MediaLib::getFileNameFromInput('icon'),
                     'name_kh' => $request->name_kh,
                 ]);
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

    public function update(Request $request){
        try{
            $validatedData = $request->validate([
                'name' => 'required',
            ]);
            $trip_issue=TripIssue::find($request->id);
            if($trip_issue) {
                if($request->icon !=null) {
                    $trip_issue->update([
                        'name' => $request->name,
                        'icon' => MediaLib::getFileNameFromInput('icon'),
                        'noted' => $request->noted,
                        'name_kh' =>$request->name_kh,
                    ]);
                }
                else{
                    $trip_issue->update([
                        'name' =>$request->name,
                        'icon' => $request->old_icon,
                        'noted' =>$request->noted,
                        'name_kh' =>$request->name_kh,
                    ]);
                }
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
