<?php

namespace App\Http\Controllers;

use App\Http\Requests\PartsCategoryRequest;
use App\Model\PartsCategoryModel;
use Illuminate\Http\Request;

class PartsCategoryController extends Controller {
	public function index() {
        $only_columns = ['name'];

        $order = in_array(request('order'), $only_columns) ? request('order') : 'created_at';

        $data = PartsCategoryModel::when(filled(request('search')), function ($q) {

            $q->where('name','LIKE', '%' . request()->get('search') . '%');

        })->orderBy($order ?? created_at, request('sort') ?? 'desc')

            ->paginate(request('limit') ?? 15)
            ->appends([
                'search' => request('search'),
                'sort' => request('sort'),
                'order' => request('order'),
            ]);

//        $records = PartsCategoryModel::orderBy('created_at', 'desc')->get();
		return view('parts_category.index', compact('data'));
	}

	public function create() {
		return view('parts_category.create');
	}

	public function store(PartsCategoryRequest $request) {
		PartsCategoryModel::create(['name' => $request->name]);
		return redirect()->route('parts-category.index');
	}

	public function edit($id) {
		$data = PartsCategoryModel::find($id);
		return view('parts_category.edit', compact('data'));
	}

	public function update(PartsCategoryRequest $request) {
		PartsCategoryModel::where('id', $request->id)->update(['name' => $request->name]);
		return redirect()->route('parts-category.index');
	}

	public function destroy(Request $request) {
		PartsCategoryModel::find($request->id)->delete();
		return redirect()->route('parts-category.index');
	}
}