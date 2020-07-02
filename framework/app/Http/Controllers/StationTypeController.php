<?php

namespace App\Http\Controllers;
use App\Model\StationType;
use Illuminate\Http\Request;
use League\Flysystem\Exception;

class StationTypeController extends Controller
{
    public function index(){
//        $data=StationType::orderBy('id', 'desc')->paginate(request('limit') ?? 15);
        $only_columns = ['name'];

        $order = in_array(request('order'), $only_columns) ? request('order') : 'created_at';

        $data=StationType::when(filled(request('search')), function ($q) {

            $q->where('name','LIKE', '%' . request()->get('search') . '%');

        })->orderBy($order, request('sort') ?? 'desc')

            ->paginate(request('limit') ?? 15)
            ->appends([
                'search' => request('search'),
                'sort' => request('sort'),
                'order' => request('order'),
            ]);
        return view('station_type.index',compact('data'));
    }

    public function create(){
        try {

            return view('station_type.create');
        }catch (Exception $exception){
            report($exception);
        }
    }

    public function store(Request $request){
        try {
            $request->validate([
                'name' => 'required',
            ]);
            StationType::create($request->only(['name','noted']));
            return redirect('/station_type');
        }catch (Exception $exception){
            report($exception);
        }
    }

    public function edit($id){
        try {
            $station_type = StationType::find($id);
            if($station_type) {

                return view('station_type.edit', compact('station_type'));
            }
        }catch (Exception $exception){
            report($exception);
        }
    }

    public function update(Request $request){
        try{
            $request->validate([
                'name' => 'required',
            ]);
            $station_type=StationType::find($request->id);
            if($station_type) {
                $station_type->update($request->only(['name','noted']));

                return redirect('/station_type');
            }
        }catch (Exception $exception){
            report($exception);
        }
    }

    public function destroy($id){
        try {
            StationType::where('id', $id)->delete();

            return redirect('/station_type');
        } catch (Exception $exception) {
            report($exception);
        }
    }
}
