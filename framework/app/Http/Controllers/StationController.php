<?php

namespace App\Http\Controllers;

use DB;
use App\Model\Station;
use App\Model\Customer;
use App\Model\Location;
use App\Model\Direction;
use App\Model\MainRoute;
use App\Model\PremiseType;
use App\Model\StationType;
use League\Flysystem\Exception;
use App\Http\Requests\Station\StationRequest;

class StationController extends Controller
{
    public function index()
    {
        $only_columns = ['location_code','name'];

        $order = in_array(request('order'), $only_columns) ? request('order') : 'created_at';

        $data = Station::when(filled(request('name')), function ($q) {
            $q->where('name','LIKE', '%' . request('name') . '%');
        })
        ->when(filled(request('location_code')), function ($q) {
            $q->where('location_code', 'LIKE', '%' . request('location_code') . '%');
        })
        ->with('station_type', 'route', 'customer')
        ->orderBy($order, request('sort') ?? 'desc')
            ->paginate(request('limit') ?? 15)
            ->appends([
                'name' => request('name'),
                'location_code' => request('location_code'),
                'sort' => request('sort'),
                'order' => request('order'),
            ]);

        return view('station.index',compact('data'));
    }

    public function create()
    {
        $station_types = StationType::select('id', 'name')->get();
        $premise_types = PremiseType::select('id', 'name')->get();
        $routes = Direction::select('id', 'name')->get();
        $customers = Customer::select('id', 'name')->get();
        $locations = Location::select('id', 'division_code')->get();

        return view('station.create',compact(
            'station_types',
            'premise_types',
            'routes',
            'customers',
            'locations'
        ));
    }

    public function store(StationRequest $request)
    {
        DB::beginTransaction();
        try{
            $station = Station::create([
                'name' => $request->name,
                'location_code' => $request->location_code,
                'maximum_do_storage' => $request->maximum_do_storage ?? null,
                'do_storage_type' => $request->do_storage_type,
                'maximum_ea92_storage' => $request->maximum_ea92_storage ?? null,
                'ea92_storage_type' => $request->ea92_storage_type,
                'maximum_ea95_storage' => $request->maximum_ea95_storage,
                'ea95_storage_type' => $request->ea95_storage_type,
                'location_id' => $request->location_id,
                'distance' => $request->distance,
                'customer_id' => $request->customer_id,
                'station_contact_number' => $request->station_contact_number,
                'station_type_id' => $request->station_type_id,
                'premise_type_id' => $request->premise_type_id,
                'route_id' => $request->route_id,
                'mission_allowance' => $request->mission_allowance,
            ]);

            DB::commit();

            return $this->ok($station);
        }catch (Exception $exception){
            report($exception);
            return $this->fail($exception->getMessage(), 500);
        }
    }

    public function edit($id)
    {
        $station = Station::find($id);
        if(!$station) {
            return $this->showNotFound();
        }

        $station_types = StationType::select('id', 'name')->get();
        $premise_types = PremiseType::select('id', 'name')->get();
        $routes = Direction::select('id', 'name')->get();
        $customers = Customer::select('id', 'name')->get();
        $locations = Location::select('id', 'division_code')->get();

        return view('station.edit',compact(
            'station',
            'station_types',
            'premise_types',
            'routes',
            'customers',
            'locations'
        ));
    }

    public function update(StationRequest $request)
    {
        DB::beginTransaction();        
        try{
            $station = Station::find($request->id);
            if(!$station) {
                return $this->showNotFound();
            }

            $station->update([
                'name' => $request->name,
                'location_code' => $request->location_code,
                'maximum_do_storage' => $request->maximum_do_storage ?? null,
                'do_storage_type' => $request->do_storage_type,
                'maximum_ea92_storage' => $request->maximum_ea92_storage ?? null,
                'ea92_storage_type' => $request->ea92_storage_type,
                'maximum_ea95_storage' => $request->maximum_ea95_storage,
                'ea95_storage_type' => $request->ea95_storage_type,
                'location_id' => $request->location_id,
                'distance' => $request->distance,
                'customer_id' => $request->customer_id,
                'station_contact_number' => $request->station_contact_number,
                'station_type_id' => $request->station_type_id,
                'premise_type_id' => $request->premise_type_id,
                'route_id' => $request->route_id,
                'mission_allowance' => $request->mission_allowance,
            ]);

            DB::commit();

            return $this->ok($station);
        }catch (Exception $exception){
            report($exception);
            return $this->fail($exception->getMessage(), 500);
        }
    }

    public function destroy($id){
        try {
            $station = Station::find($id);
            if(!$station) {
                return $this->showNotFound();
            }
            $station->delete();
            
            return redirect('/station');
        }catch (Exception $exception){
            report($exception);
            return $this->fail($exception->getMessage(), 500);
        }
    }
}
