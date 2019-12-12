<?php

namespace App\Http\Controllers;

use App\Http\Requests\IncomeCatRequest;
use App\Model\IncCats;
use Auth;
use Illuminate\Http\Request;
use Redirect;

class IncomeCategories extends Controller {
	public function index(Request $request) {
		$data['data'] = IncCats::get();

		return view("income.cats", $data);
	}
	public function create() {

		return view("income.catadd");
	}

	public function destroy(Request $request) {
		IncCats::find($request->get('id'))->income()->delete();
		IncCats::find($request->get('id'))->delete();

		return redirect()->route('incomecategories.index');
	}

	public function store(IncomeCatRequest $request) {

		IncCats::create([
			"name" => $request->get("name"),
			"user_id" => Auth::id(),
			"type" => "u",

		]);

		return Redirect::route("incomecategories.index");

	}

	public function edit(IncCats $incomecategory) {

		return view("income.catedit", compact("incomecategory"));
	}

	public function update(IncomeCatRequest $request) {

		$user = IncCats::whereId($request->get("id"))->first();
		$user->name = $request->get("name");
		$user->user_id = Auth::id();
		$user->save();

		return Redirect::route("incomecategories.index");
	}

}
