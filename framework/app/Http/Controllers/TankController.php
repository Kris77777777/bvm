<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Model\Tank;
class TankController extends Controller
{
    public function index(){
        $tanks=Tank::all();

        return view('tank.index',compact('tanks'));
    }

    public function create(){
        try {

            return view('tank.create');
        }catch (Exception $exception){
            report($exception);
        }
    }

    public function store(Request $request){
        $request->validate([
            'maximum_oil_height' => 'required|regex:/^\d*(\.\d{2})?$/',
            'maximum_storage_capacity' => 'required|regex:/^\d*(\.\d{2})?$/',
            'maximum_storage_capacity' => 'required|regex:/^\d*(\.\d{2})?$/',
            'non_recoverable_amount' => 'required|regex:/^\d*(\.\d{2})?$/',
            'the_amount_of_oil_in_the_air' => 'required|regex:/^\d*(\.\d{2})?$/',
            'mt' => 'required|regex:/^\d*(\.\d{2})?$/',
        ]);

        Tank::create($request->only(['product_by_airbag',
            'maximum_oil_height',
            'maximum_storage_capacity',
            'non_recoverable_amount',
            'the_amount_of_oil_in_the_air',
            'mt']));

        return redirect('/tank');
    }

    public function edit($id){
        try {
            $tank = Tank::find($id);
            if($tank) {

                return view('tank.edit', compact('tank'));
            }
        }catch (Exception $exception){
            report($exception);
        }
    }

    public function update(Request $request){
        $request->validate([
            'maximum_oil_height' => 'required|regex:/^\d*(\.\d{2})?$/',
            'maximum_storage_capacity' => 'required|regex:/^\d*(\.\d{2})?$/',
            'maximum_storage_capacity' => 'required|regex:/^\d*(\.\d{2})?$/',
            'non_recoverable_amount' => 'required|regex:/^\d*(\.\d{2})?$/',
            'the_amount_of_oil_in_the_air' => 'required|regex:/^\d*(\.\d{2})?$/',
            'mt' => 'required|regex:/^\d*(\.\d{2})?$/',
        ]);

        try{
            $tank=Tank::find($request->id);
            if($tank) {
                $tank->update($request->only(['product_by_airbag',
                    'maximum_oil_height',
                    'maximum_storage_capacity',
                    'non_recoverable_amount',
                    'the_amount_of_oil_in_the_air',
                    'mt']));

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
