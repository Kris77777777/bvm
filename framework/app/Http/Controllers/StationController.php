<?php

namespace App\Http\Controllers;

use App\Model\Station;
use Illuminate\Http\Request;
use League\Flysystem\Exception;

class StationController extends Controller
{
    public function index(){
        $stations=Station::all();

        return view('station.index',compact('stations'));
    }

    public function create(){

        return view('station.create');
    }

    public function store(Request $request){
        try{
            $request->validate([
                'maximum_storage_capacity' => 'required|regex:/^\d*(\.\d{2})?$/'
            ]);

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

    public function update(Request $request){
        try{
            $request->validate([
                'maximum_storage_capacity' => 'required|regex:/^\d*(\.\d{2})?$/'
            ]);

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
