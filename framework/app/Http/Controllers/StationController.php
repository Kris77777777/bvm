<?php

namespace App\Http\Controllers;

use App\Model\Station;
use Illuminate\Http\Request;
use League\Flysystem\Exception;
use App\Http\Requests\StationRequest;
class StationController extends Controller
{
    public function index(){
        $stations=Station::all();

        return view('station.index',compact('stations'));
    }

    public function create(){

        return view('station.create');
    }

    public function store(StationRequest $request){
        try{

            Station::create($request->only(['code','name','maximum_storage_capacity']));

            return redirect('station');
        }catch (Exception $exception){
            report($exception);
        }
    }

    public function edit($id){
        try {
            $station = Station::find($id);
            if($station) {

                return view('station.edit', compact('station'));
            }
        }catch (Exception $exception){
            report($exception);
        }
    }

    public function update(StationRequest $request){
        try{
           $station=Station::find($request->id);
           if($station){
               $station->update($request->only(['code','name','maximum_storage_capacity']));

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
