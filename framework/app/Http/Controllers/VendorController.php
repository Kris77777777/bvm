<?php

namespace App\Http\Controllers;
use App\Http\Requests\VendorRequest;
use App\Model\Province;
use App\Model\Vendor;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Input;

class VendorController extends Controller {
	public function index() {

        $only_columns = ['name','type'];

        $order = in_array(request('order'), $only_columns) ? request('order') : 'created_at';

        $index['data'] = Vendor::when(filled(request('search')), function ($q) {

            $q->where('name','LIKE', '%' . request()->get('search') . '%');

        })->orderBy($order ?? created_at, request('sort') ?? 'desc')

            ->paginate(request('limit') ?? 15)
            ->appends([
                'search' => request('search'),
                'sort' => request('sort'),
                'order' => request('order'),
            ]);

		return view('vendors.index', $index);
	}

	public function create() {
		$vendor_types = Vendor::orderBy("name")->groupBy("type")->get()->pluck("type")->toArray();
		array_push($vendor_types, "Machinaries", "Fuel", "Parts", "Add New");
		$vendor_types = array_unique($vendor_types);
		$provinces=Province::all();
		return view('vendors.create', compact("vendor_types","provinces"));
	}

	private function upload_file($file, $field, $id) {
		$destinationPath = './uploads'; // upload path
		$extension = $file->getClientOriginalExtension();
		$fileName1 = Str::uuid() . '.' . $extension;

		$file->move($destinationPath, $fileName1);

		$x = Vendor::find($id)->update([$field => $fileName1]);

	}

	public function store(VendorRequest $request) {

		$form_data = $request->all();
		unset($form_data['photo']);
		unset($form_data['udf']);
		$id = Vendor::create($form_data)->id;
		$vendor = Vendor::find($id);
		$vendor->udf = serialize($request->get('udf'));
		$vendor->save();
		if (Input::hasFile('photo') && Input::file('photo')->isValid()) {
			$this->upload_file(Input::file('photo'), "photo", $id);
		}
		return redirect()->route('vendors.index');

	}

	public function edit($id) {
		$index['data'] = Vendor::whereId($id)->first();
		$vendor_types = Vendor::orderBy("name")->groupBy("type")->get()->pluck("type")->toArray();
		array_push($vendor_types, "Machinaries", "Fuel", "Parts");
		$index['vendor_types'] = array_unique($vendor_types);
		$index['udfs'] = unserialize($index['data']->udf);
		$index['provinces']=Province::all();
		return view("vendors.edit", $index);
	}

	public function update(Request $request) {
	    $request->validate([
            'name' => 'required',
            'type' => 'required',
            'website' => 'required',
            'phone' => 'required',
            'address1' => 'required',
            'email' => 'required|unique:vendors,email,' .$request->get("id"),
//            'city' => 'required',
        ]);
//		$vendor = $request->get('id');
		$vendor = Vendor::find($request->get("id"));
		$vendor->name = $request->get('name');
		$vendor->type = $request->get('type');
		$vendor->website = $request->get('website');
		$vendor->note = $request->get('note');
		$vendor->phone = $request->get('phone');
		$vendor->address1 = $request->get('address1');
		$vendor->address2 = $request->get('address2');
//		$vendor->city = $request->get('city');
		$vendor->province = $request->get('province');
		$vendor->email = $request->get('email');
		// $vendor->photo = $request->get('photo');
		$vendor->udf = serialize($request->get('udf'));
		$vendor->save();
		if (Input::hasFile('photo') && Input::file('photo')->isValid()) {
			$this->upload_file(Input::file('photo'), "photo", $vendor->id);
		}
		return redirect()->route('vendors.index');
	}

	public function destroy(Request $request) {
		Vendor::find($request->get('id'))->delete();
		return redirect()->route('vendors.index');
	}
}
