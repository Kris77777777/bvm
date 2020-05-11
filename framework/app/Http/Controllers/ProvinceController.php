<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProvinceRequest;
use App\Model\Province;
use League\Flysystem\Exception;

class ProvinceController extends Controller
{
    public function index(){
        $provinces=Province::orderBy('created_at', 'desc')->get();

        return view('province.index',compact('provinces'));
    }

    public function create(){
        try {

            return view('province.create');
        }catch (Exception $exception){
            report($exception);
        }
    }

    public function store(ProvinceRequest $request){
        try {
            Province::create($request->only(['code', 'name', 'noted','name_kh','noted_kh']));
            return redirect('/province');
        }catch (Exception $exception){
            report($exception);
        }
    }

    public function edit($id){
        try {
            $province = Province::find($id);
            if($province) {

                return view('province.edit', compact('province'));
            }
        }catch (Exception $exception){
            report($exception);
        }
    }

    public function update(ProvinceRequest $request){
        try{
            $province=Province::find($request->id);
            if($province) {
                $province->update($request->only(['code','name','noted','name_kh','noted_kh']));

                return redirect('/province');
            }
        }catch (Exception $exception){
            report($exception);
        }
    }

    public function destroy($id){
        try {
            Province::where('id', $id)->delete();

            return redirect('/province');
        } catch (Exception $exception) {
            report($exception);
        }
    }
}
