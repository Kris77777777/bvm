<?php

namespace App\Http\Controllers;

use App\Model\Station;
use App\Model\StationType;
use Illuminate\Http\Request;
use League\Flysystem\Exception;
use App\Http\Requests\StationRequest;
class StationController extends Controller
{
    public function index(){
//        $data=Station::with('station_types')->orderBy('created_at', 'desc')->paginate(request('limit') ?? 15);
        $only_columns = ['code','name'];

        $order = in_array(request('order'), $only_columns) ? request('order') : 'created_at';

        $data=Station::with('station_types')->when(filled(request('search')), function ($q) {

            $q->where('name','LIKE', '%' . request()->get('search') . '%');

        })->orderBy($order, request('sort') ?? 'desc')

            ->paginate(request('limit') ?? 15)
            ->appends([
                'search' => request('search'),
                'sort' => request('sort'),
                'order' => request('order'),
            ]);
        return view('station.index',compact('data'));
    }

    public function create(){
        $station_types=StationType::all();
        return view('station.create',compact('station_types'));
    }

    public function store(StationRequest $request){
        try{
            $station=Station::create($request->only(['code','name','maximum_storage_capacity','name_kh']));
            $station->station_types()->sync($request->station_type_id);
            return redirect('station');
        }catch (Exception $exception){
            report($exception);
        }
    }

    public function edit($id){
        try {
            $station = Station::with('station_types')->find($id);
            $station_types=StationType::all();
            if($station) {

                return view('station.edit', compact('station','station_types'));
            }
        }catch (Exception $exception){
            report($exception);
        }
    }

    public function update(StationRequest $request){
        try{
           $station=Station::find($request->id);
           if($station){
               $station->update($request->only(['code','name','maximum_storage_capacity','name_kh']));
               $station->station_types()->sync($request->station_type_id);
               return redirect('station');
           }
        }catch (Exception $exception){
            report($exception);
        }
    }

    public function destroy($id){
        try {
            $station= Station::find($id);
            if ($station) {
                $station->delete();

                return redirect('station');
            }
        }catch (Exception $exception){
            report($exception);
        }
    }
}
