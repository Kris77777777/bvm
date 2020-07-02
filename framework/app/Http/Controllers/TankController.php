<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Model\Tank;
use App\Http\Requests\TankRequest;
class TankController extends Controller
{
    public function index(){
        $only_columns = ['product_by_airbag'];

        $order = in_array(request('order'), $only_columns) ? request('order') : 'created_at';

        $data =Tank::when(filled(request('search')), function ($q) {

            $q->where('product_by_airbag','LIKE', '%' . request()->get('search') . '%');

        })->orderBy($order ?? created_at, request('sort') ?? 'desc')

            ->paginate(request('limit') ?? 15)
            ->appends([
                'search' => request('search'),
                'sort' => request('sort'),
                'order' => request('order'),
            ]);
        $tanks=Tank::orderBy('created_at', 'desc')->get();

        return view('tank.index',compact('data'));
    }

    public function create(){
        try {

            return view('tank.create');
        }catch (Exception $exception){
            report($exception);
        }
    }

    public function store(TankRequest $request){

        Tank::create($request->only(['product_by_airbag',
            'product_by_airbag_kh',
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

    public function update(TankRequest $request){
        try{
            $tank=Tank::find($request->id);
            if($tank) {
                $tank->update($request->only(['product_by_airbag',
                    'product_by_airbag_kh',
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
