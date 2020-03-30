<?php

namespace App\Http\Controllers;

use App\Model\Station;
use Illuminate\Http\Request;

class StationController extends Controller
{
    public function index(){
        return view('station.index');
    }
    public function create(){
        return view('station.create');
    }
    public function edit($id){
        try {
            $stations = Station::find($id);
            if($stations) {
                return view('province.edit', compact('provinces'));
            }
        }catch (Exception $exception){
            report($exception);
        }
    }
    public function update($id){

    }
    public function destroy($id){
        try {
            $station= Station::find($id);
            if ($station) {
                $station->delete();
            }
        }catch (Exception $exception){
            report($exception);
        }
    }
}
