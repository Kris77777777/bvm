<?php

namespace App\Http\Controllers;
use App\Model\StationType;
use Illuminate\Http\Request;
use League\Flysystem\Exception;
use App\Http\Requests\Station\StoreStationTypeRequest;

class StationTypeController extends Controller
{
    public function index(){
        $only_columns = ['name'];

        $order = in_array(request('order'), $only_columns) ? request('order') : 'created_at';

        $data = StationType::when(filled(request('name')), function ($q) {

            $q->where('name','LIKE', '%' . request()->get('name') . '%');

        })->orderBy($order, request('sort') ?? 'desc')

            ->paginate(request('limit') ?? 15)
            ->appends([
                'name' => request('name'),
                'sort' => request('sort'),
                'order' => request('order'),
            ]);
        return view('station_type.index',compact('data'));
    }

    public function create(){
        
        return view('station_type.create');
    }

    public function store(StoreStationTypeRequest $request){
        try {
            $station_type = StationType::create([
                'name' => $request->name,
                'noted' => $request->description
            ]);

            return $this->ok($station_type);
        }catch (Exception $e){
            report($e);
            return $this->fail($e->getMessage());
        }
    }

    public function edit($id){
        $station_type = StationType::find($id);

        if(!$station_type) {
            return $this->showNotFound();
        }
        
        return view('station_type.edit', compact('station_type'));
    }

    public function update(StoreStationTypeRequest $request){
        try{
            $station_type = StationType::find($request->id);
            if($station_type) {
                $station_type->update([
                    'name' => $request->name,
                    'noted' => $request->description
                ]);

                return $this->ok($station_type);
            }
        }catch (Exception $e){
            report($e);
            return $this->fail($e->getMessage());
        }
    }

    public function destroy($id){
        try {
            $station_type = StationType::where('id', $id)->delete();
            if(!$station_type) {
                return $this->showNotFound();
            }

            return redirect('/station_type');
        } catch (Exception $exception) {
            report($exception);
        }
    }
}
