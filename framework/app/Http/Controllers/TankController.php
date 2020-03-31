<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TankController extends Controller
{
    public function index(){
        $tanks=Tank::all();
        return view('province.index',compact('tank'));
    }
    public function create(){
        try {
            return view('tank.create');
        }catch (Exception $exception){
            report($exception);
        }
    }
    public function store(Request $request){
        Tank::create($request->only(['code','name','noted']));
    }
    public function edit($id){
        try {
            $tank = Tank::find($id);
            if($tank) {
                return view('Tank.edit', compact('tank'));
            }
        }catch (Exception $exception){
            report($exception);
        }
    }
    public function update(Request $request){
        try{
            $tank=Tank::find($request->id);
            if($tank) {
                $tank->update($request->only(['code','name','noted']));
                return redirect('/tank');
            }
        }catch (Exception $exception){
            report($exception);
        }
    }
    public function destroy($id){
        try {
            Tank::where('id', $id)->delete();
            return redirect('/tank');
        } catch (Exception $exception) {
            report($exception);
        }
    }
}
