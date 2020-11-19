<?php

namespace App\Http\Controllers;
use App\Http\Requests\VehicleTypeRequest;
use App\Model\FareSettings;
use App\Model\VehicleTypeModel;
use Illuminate\Http\Request;
use DB;

class VehicleTypeController extends Controller {

	public function index() 
	{
        $only_columns = ['vehicletype','displayname','seats'];

        $order = in_array(request('order'), $only_columns) ? request('order') : 'created_at';

        $index['data'] =VehicleTypeModel::when(filled(request('search')), function ($q) {

            $q->where('vehicletype','LIKE', '%' . request()->get('search') . '%');
        })->orderBy($order, request('sort') ?? 'desc')

            ->paginate(request('limit') ?? 15)
            ->appends([
                'search' => request('search'),
                'sort' => request('sort'),
                'order' => request('order'),
            ]);

//        $index['data'] = VehicleTypeModel::paginate(request('limit') ?? 15);
		return view('vehicle_types.index', $index);
	}

	public function create() {
		return view('vehicle_types.create');
	}
 
	public function store(VehicleTypeRequest $request) 
	{
		if ($request->isenable == 1) {
			$enable = 1;
		} else {
			$enable = 0;
		}
		$new = VehicleTypeModel::create([
			'vehicletype' => $request->vehicletype,
			'displayname' => $request->displayname,
			'isenable' => $enable,
			'seats' => $request->seats,
		]);
		$file = $request->file('icon');

		if ($request->hasFile('icon') && $request->file('icon')->isValid()) {
			$destinationPath = './uploads'; // upload path
			$extension = $file->getClientOriginalExtension();

			$fileName1 = 'vehicle_type_' . time() . '.' . $extension;

			$file->move($destinationPath, $fileName1);
			$new->icon = $fileName1;
			$new->save();
		}

		$key = $request->get('vehicletype');
		FareSettings::create(['key_name' => strtolower(str_replace(" ", "", $key)) . '_base_fare', 'key_value' => '500', 'type_id' => $new->id]);
		FareSettings::create(['key_name' => strtolower(str_replace(" ", "", $key)) . '_base_km', 'key_value' => '10', 'type_id' => $new->id]);
		FareSettings::create(['key_name' => strtolower(str_replace(" ", "", $key)) . '_base_time', 'key_value' => '2', 'type_id' => $new->id]);
		FareSettings::create(['key_name' => strtolower(str_replace(" ", "", $key)) . '_std_fare', 'key_value' => '20', 'type_id' => $new->id]);
		FareSettings::create(['key_name' => strtolower(str_replace(" ", "", $key)) . '_weekend_base_fare', 'key_value' => '500', 'type_id' => $new->id]);
		FareSettings::create(['key_name' => strtolower(str_replace(" ", "", $key)) . '_weekend_base_km', 'key_value' => '10', 'type_id' => $new->id]);
		FareSettings::create(['key_name' => strtolower(str_replace(" ", "", $key)) . '_weekend_wait_time', 'key_value' => '2', 'type_id' => $new->id]);
		FareSettings::create(['key_name' => strtolower(str_replace(" ", "", $key)) . '_weekend_std_fare', 'key_value' => '20', 'type_id' => $new->id]);
		FareSettings::create(['key_name' => strtolower(str_replace(" ", "", $key)) . '_night_base_fare', 'key_value' => '500', 'type_id' => $new->id]);
		FareSettings::create(['key_name' => strtolower(str_replace(" ", "", $key)) . '_night_base_km', 'key_value' => '10', 'type_id' => $new->id]);
		FareSettings::create(['key_name' => strtolower(str_replace(" ", "", $key)) . '_night_wait_time', 'key_value' => '2', 'type_id' => $new->id]);
		FareSettings::create(['key_name' => strtolower(str_replace(" ", "", $key)) . '_night_std_fare', 'key_value' => '20', 'type_id' => $new->id]);

		return redirect()->route('vehicle-types.index')->with('success', 'This Vehicle Type has Created Successfully!');
	}

	public function edit($id) {
		$data['vehicle_type'] = VehicleTypeModel::findOrFail($id);
		return view('vehicle_types.edit', $data);
	}

	public function update(VehicleTypeRequest $request) 
	{
		if ($request->isenable == 1) {
			$enable = 1;
		} else {
			$enable = 0;
		}

		$data = VehicleTypeModel::find($request->get('id'));
		$data->update([
			'vehicletype' => $request->vehicletype,
			'displayname' => $request->displayname,
			'isenable' => $enable,
			'seats' => $request->seats,
		]);

		$file = $request->file('icon');
		if ($request->hasFile('icon') && $request->file('icon')->isValid()) {
			$destinationPath = './uploads'; // upload path
			$extension = $file->getClientOriginalExtension();

			$fileName1 = 'vehicle_type_' . time() . '.' . $extension;

			$file->move($destinationPath, $fileName1);
			$data->icon = $fileName1;
			$data->save();
		}

		$settings = FareSettings::where('type_id', $request->get('id'))->get();
		// dd($settings);
		foreach ($settings as $key) {
			// echo "old  " . $key->key_name . "  === ";
			// echo "new " . str_replace($request->get('old_type'), strtolower(str_replace(' ', '', $request->get('type'))), $key->key_name) . "<br>";

			// update key_name in fare settings
			$key->key_name = str_replace($request->get('old_type'), strtolower(str_replace(' ', '', $request->get('vehicletype'))), $key->key_name);
			$key->save();
		}

		return redirect()->route('vehicle-types.index')->with('success', 'This Vehicle Type has Updated Successfully!');
	}

	public function approve(Request $request, $id)
    {
        try {
            DB::beginTransaction();

            $data = VehicleTypeModel::findOrFail($id);
			
            $data->update($request->only('is_approve') + [
				'approved_by' => auth()->user()->id
			]);

            DB::commit();
            return redirect()->route('vehicle-types.index')->with('success', 'This Vehicle Type has Approved!');
        } catch (\Exception $e) {
            DB::rollBack();
            return self::fail($e->getMessage(), 500);
        }
	}
	
	public function destroy(Request $request) 
	{
		VehicleTypeModel::find($request->get('id'))->delete();
	
		return redirect()->route('vehicle-types.index')->with('success', 'This Vehicle Type has Deleted Successfully!');
	}
}