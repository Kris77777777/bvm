<?php

namespace App\Http\Controllers;

use DB;
use Exception;
use App\Model\User;
use App\Model\Commune;
use App\Model\District;
use App\Model\Location;
use App\Model\Province;
use Illuminate\Http\Request;
use App\Http\Requests\Location\StoreLocationRequest;

class LocationController extends Controller
{
    public function index()
    {
        $only_columns = ['name'];

        $order = in_array(request('order'), $only_columns) ? request('order') : 'created_at';

		$approved_by = request()->approved_by;
		$province = request()->province;

        $sort = request()->sort;

        $q = Location::where('deleted_at', null)
			->when(filled($approved_by), function($q) use ($approved_by){
				$q->where('approved_by', $approved_by);
			})
			->when(filled($province), function($q) use ($province){
				$q->where('province_id', $province);
			})
			->orderBy($order ?? 'created_at', request('sort') ?? 'desc');

		$data['data'] = $q
			->with('province', 'district', 'commune', 'user')
			->paginate(request('limit') ?? 15)
            ->appends([
				'approved_by' => request('approved_by'),
				'province' => request('province'),
                'sort' => request('sort'),
                'order' => request('order'),
			]);

		$users = User::get();
		$provinces = Province::select('id', 'name')->get();

		return view("locations.index", compact('users', 'provinces'), $data);
	}

	public function create()
    {
		$provinces = Province::select('id', 'name', 'code')->get();
        $districts = District::select('id', 'name', 'province_id', 'code')->get();
        $communes = Commune::select('id', 'name', 'district_id', 'code')->get();
		
		return view("locations.create", compact(
			'provinces', 
			'districts',
			'communes'
		));
    }
    
    public function store(StoreLocationRequest $request)
    {
        try{
            $location = Location::create([
                'province_id' => $request->province_id,
                'province_code' => $request->province_code,
                'district_id' => $request->district_id,
                'district_code' => $request->district_code,
                'commune_id' => $request->commune_id,
                'commune_code' => $request->commune_code,
                'division_code' => $request->division_code,
                'note' => $request->note,
                'is_approved' => false,
            ]);

            return $this->ok($location);
        }catch(Exception $e) {
            return $this->fail($e->getMessage());
        }
    }

    public function edit($id)
    {
        $location = Location::find($id);

        if(!$location) {
            return $this->fail(
                __('validation.validate.not_found', [
                    'attribute' => 'location'
                ])
            );
        }
        $provinces = Province::select('id', 'name', 'code')->get();
        $districts = District::select('id', 'name', 'province_id', 'code')->get();
        $communes = Commune::select('id', 'name', 'district_id', 'code')->get();

        return view('locations.edit', compact(
                'provinces', 
                'districts', 
                'communes',
                'location'));
    }

    public function update(StoreLocationRequest $request)
    {
        try{
            $location = Location::find($request->id);
            if(!$location) {
                return $this->fail(
                    __('validation.validate.not_found', [
                        'attribute' => 'location'
                    ])
                );
            }

            $location->update([
                'province_id' => $request->province_id,
                'province_code' => $request->province_code,
                'district_id' => $request->district_id,
                'district_code' => $request->district_code,
                'commune_id' => $request->commune_id,
                'commune_code' => $request->commune_code,
                'division_code' => $request->division_code,
                'note' => $request->note,
            ]);

            return $this->ok($location);
        }catch(Exception $e) {
            return $this->fail($e->getMessage());
        }
    }

    public function destroy(Request $request)
    {
        $location = Location::where('is_approved', false)->find($request->id);
        if(!$location) {
            return redirect('/location')
            ->with('success', __('validation.validate.not_found', [
                'attribute' => 'location'
            ]));
        }

        $location->delete();
	
		return redirect('/location')->with('success', 'This Location has Deleted Successfully!');;
    }

    public function approve(Request $request, $id)
    {
        try {
            DB::beginTransaction();

            $location = Location::where('is_approved', false)->find($id);
            if(!$location) {
                return redirect('/location')
                ->with('success', __('validation.validate.not_found', [
                    'attribute' => 'location'
                ]));
            }
			
            $location->update($request->only('is_approved') + [
				'approved_by' => auth()->user()->id
			]);

            DB::commit();

            return redirect('/location')->with('success', 'This Location has Approved!');
        } catch (Exception $e) {
            DB::rollBack();
            return self::fail($e->getMessage(), 500);
        }
    }
}
