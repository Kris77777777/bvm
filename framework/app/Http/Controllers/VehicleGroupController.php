<?php

namespace App\Http\Controllers;
use App\Http\Requests\VehicleGroupRequest;
use App\Model\VehicleGroupModel;
use Illuminate\Http\Request;

class VehicleGroupController extends Controller {
	public function index() {
		// $index['test'] = DB::table('vehicles')->where('group_id', '1')->count('group_id');
		// $index['test'] = "select count('group_id') from vehicles where group_id = 1";
        $only_columns = ['name'];

        $order = in_array(request('order'), $only_columns) ? request('order') : 'created_at';

        $index['data'] = VehicleGroupModel::withCount('vehicles')->when(filled(request('search')), function ($q) {
                            $q->where('name', 'LIKE', '%' . request()->get('search') . '%');
                        })
                        ->orderBy($order, request('sort') ?? 'desc')
                        ->paginate(request('limit') ?? 15)
                        ->appends([
                            'search' => request('search'),
                            'sort' => request('sort'),
                            'order' => request('order'),
                        ]);

		return view('vehicle_groups.index', $index);
	}

	public function create() {
		return view('vehicle_groups.create');
	}

	public function store(VehicleGroupRequest $request) {

		$group = new VehicleGroupModel();
		$group->name = $request->get('name');
		$group->description = $request->get('description');
//		$group->note = $request->get('note');
		$group->save();
		return redirect()->route('vehicle_group.index');
	}

	public function edit($id) {
		$index['data'] = VehicleGroupModel::where('id', $id)->first();
		return view('vehicle_groups.edit', $index);

	}

	public function update(VehicleGroupRequest $request) {

		$group = VehicleGroupModel::find($request->get('id'));
		$group->name = $request->get('name');
		$group->description = $request->get('description');
//		$group->note = $request->get('note');
		$group->save();
		return redirect()->route('vehicle_group.index');

	}

	public function destroy(Request $request) {
		VehicleGroupModel::find($request->get('id'))->delete();

		return redirect()->route('vehicle_group.index');
	}
}
