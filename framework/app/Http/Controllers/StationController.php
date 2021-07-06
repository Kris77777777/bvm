<?php

namespace App\Http\Controllers;

use DB;
use App\Model\Commune;
use App\Model\Product;
use App\Model\Station;
use App\Model\Village;
use App\Model\Customer;
use App\Model\District;
use App\Model\Location;
use App\Model\Province;
use App\Model\Direction;
use App\Model\MainRoute;
use App\Model\PremiseType;
use App\Model\StationType;
use Illuminate\Http\Request;
use League\Flysystem\Exception;
use App\Model\StationProductStorage;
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
        ->withCount('orders')
        ->with(
            'station_type', 
            'route', 
            'customer', 
            'creator',
            'approver') 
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
        $station_types = StationType::approved()->select('id', 'name')->get();
        $premise_types = PremiseType::select('id', 'name')->get();
        $routes = Direction::approved()->select('id', 'name')->get();
        $customers = Customer::approved()->select('id', 'name', 'customer_no')->get();
        $products = Product::approved()->select('id', 'name')->get();
        $provinces = Province::select('id', 'name', 'code')->get();
        $districts = District::select('id', 'name', 'province_id', 'code')->get();
        $communes = Commune::select('id', 'name', 'district_id', 'code')->get();
        $villages = Village::select('id', 'name', 'commune_id', 'code')->get();
		

        return view('station.create',compact(
            'station_types',
            'premise_types',
            'routes',
            'customers',
            'products',
            'provinces',
            'districts',
            'communes',
            'villages'
        ));
    }

    public function store(StationRequest $request)
    {
        DB::beginTransaction();
        try{
            $station = Station::create([
                'name' => $request->name,
                'location_code' => $request->location_code,
                'location_id' => $request->location_id,
                'distance' => $request->distance,
                'customer_id' => $request->customer_id,
                'station_contact_number' => $request->station_contact_number,
                'station_type_id' => $request->station_type_id,
                'premise_type_id' => $request->premise_type_id,
                'route_id' => $request->route_id,
                'mission_allowance' => $request->mission_allowance,
                'province_id' => $request->province_id,
                'province_code' => $request->province_code,
                'district_id' => $request->district_id,
                'district_code' => $request->district_code,
                'commune_id' => $request->commune_id,
                'commune_code' => $request->commune_code,
                'village_id' => $request->village_id,
                'village_code' => $request->village_code,
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
            ]);

            if($station) {
                StationProductStorage::store($request->storages, $station->id);
            }

            DB::commit();

            return $this->ok($station);
        }catch (Exception $exception){
            report($exception);
            return $this->fail($exception->getMessage(), 500);
        }
    }

    public function edit($id)
    {
        $station = Station::with('storages')->find($id);
        if(!$station) {
            return $this->showNotFound();
        }

        $station_types = StationType::approved()->select('id', 'name')->get();
        $premise_types = PremiseType::select('id', 'name')->get();
        $routes = Direction::approved()->select('id', 'name')->get();
        $customers = Customer::approved()->select('id', 'name', 'customer_no')->get();
        $products = Product::approved()->select('id', 'name')->get();
        $provinces = Province::select('id', 'name', 'code')->get();
        $districts = District::select('id', 'name', 'province_id', 'code')->get();
        $communes = Commune::select('id', 'name', 'district_id', 'code')->get();
        $villages = Village::select('id', 'name', 'commune_id', 'code')->get();

        return view('station.edit',compact(
            'station',
            'station_types',
            'premise_types',
            'routes',
            'customers',
            'products',
            'provinces',
            'districts',
            'communes',
            'villages'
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
                'distance' => $request->distance,
                'customer_id' => $request->customer_id,
                'station_contact_number' => $request->station_contact_number,
                'station_type_id' => $request->station_type_id,
                'premise_type_id' => $request->premise_type_id,
                'route_id' => $request->route_id,
                'mission_allowance' => $request->mission_allowance,
                'province_id' => $request->province_id,
                'province_code' => $request->province_code,
                'district_id' => $request->district_id,
                'district_code' => $request->district_code,
                'commune_id' => $request->commune_id,
                'commune_code' => $request->commune_code,
                'village_id' => $request->village_id,
                'village_code' => $request->village_code,
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
                'status' => 'pending'
            ]);

            if($station) {
                StationProductStorage::store($request->storages, $request->id);
            }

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

    public function approve(Request $request, $id)
    {
        try {
            DB::beginTransaction();

            $data = Station::find($id);

            if(!$data) {
                return $this->showNotFound();
            }
            $data->update([
                'status' => 'approved',
                'approved_by' => auth()->user()->id
			]);

            DB::commit();
            return redirect()->to('/station')->with('success', 'This Station has Approved!');
        } catch (\Exception $e) {
            DB::rollBack();
            return self::fail($e->getMessage(), 500);
        }
    }
}
