<?php

namespace App\Http\Controllers;

use App\Model\Province;
use Illuminate\Http\Request;
use League\Flysystem\Exception;

class ProvinceController extends Controller
{
    public function index(){
        return view('province.index');
    }
    public function create(){
        try {
            return view('province.create');
        }catch (Exception $exception){
            report($exception);
        }
    }
    public function edit($id){
        try {
            $provinces = Province::find($id);
            if($provinces) {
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
            $province = Province::find($id);
            if ($province) {
                $province->delete();
            }
        }catch (Exception $exception){
            report($exception);
        }
    }
}
