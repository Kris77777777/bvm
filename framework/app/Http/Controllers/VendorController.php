<?php

namespace App\Http\Controllers;
use Input;
use App\Model\Media;
use App\Model\Vendor;
use App\Core\MediaLib;
use App\Model\Province;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Requests\VendorRequest;

class VendorController extends Controller {
	public function index() {

        $only_columns = ['name','type'];

        $order = in_array(request('order'), $only_columns) ? request('order') : 'created_at';

        $index['data'] = Vendor::when(filled(request('name')), function ($q) {
            $q->where('name','LIKE', '%' . request()->get('name') . '%');
		})
		->when(filled(request('phone_number')), function ($q) {
            $q->where('phone_number', 'LIKE', '%' . request()->get('phone_number') . '%');
		})
		->orderBy($order ?? created_at, request('sort') ?? 'desc')
            ->paginate(request('limit') ?? 15)
            ->appends([
				'name' => request('name'),
				'phone_number' => request('phone_number'),
                'sort' => request('sort'),
                'order' => request('order'),
            ]);

		return view('vendors.index', $index);
	}

	public function create() {
		
		return view('vendors.create');
	}

	public function store(VendorRequest $request) {
		try{
			\DB::beginTransaction();
            $vendor = Vendor::create([
                'name' => $request->name,
                'phone_number' => $request->phone_number,
                'email' => $request->email ?? null,
                'website' => $request->website ?? null,
                'address1' => $request->address1 ?? null,
				'address2' => $request->address2 ?? null,
				'description' => $request->description ?? null,
            ]);

            if(filled($request->image)) {
				$vendor->update([
					'image' => MediaLib::generateImageBase64($request->image)
				]);
			}
			if(filled($request->images)) {
                Media::store($request->images, Vendor::class, $vendor->id);
            }

            if(filled($request->documents)) {
                Media::store($request->documents, Vendor::class, $vendor->id, true);
			}
			\DB::commit();

            return $this->ok($vendor);
        }catch(\Exception $e) {
            return $this->fail($e->getMessage());
        }
	}

	public function edit($id) 
	{
		$vendor = Vendor::with('documents', 'images')->find($id);
		if(!$vendor) return $this->showNotFound();
		$vendor->image = asset($vendor->image);

		return view("vendors.edit", compact('vendor'));
	}

	public function update(VendorRequest $request) {
	    try{
			\DB::beginTransaction();
			$vendor = Vendor::find($request->id);
			if(!$vendor) return $this->showNotFound();

            $vendor->update([
                'name' => $request->name,
                'phone_number' => $request->phone_number,
                'email' => $request->email ?? null,
                'website' => $request->website ?? null,
                'address1' => $request->address1 ?? null,
				'address2' => $request->address2 ?? null,
				'description' => $request->description ?? null,
				'status' => 'pending'
            ]);

            if(filled($request->image)) {
				$vendor->update([
					'image' => MediaLib::generateImageBase64($request->image)
				]);
			}

			if(filled($request->images)) {
                Media::store($request->images, Vendor::class, $request->id);
            }

            if(filled($request->documents)) {
                Media::store($request->documents, Vendor::class, $request->id, true);
			}
			\DB::commit();

            return $this->ok($vendor);
        }catch(\Exception $e) {
            return $this->fail($e->getMessage());
        }
	}

	public function destroy(Request $request) {
		$vendor = Vendor::find($request->id);
		if(!$vendor) return $this->showNotFound();
		$vendor->delete();

		session()->put('success', 'Vendor has been deleted successfully.');

		return redirect()->route('vendors.index');
	}

	public function approve(Request $request, $id)
    {
        try {
            \DB::beginTransaction();

            $data = Vendor::find($id);

            if(!$data) return $this->showNotFound();

            $data->update([
                'status' => 'approved',
                'approved_by' => auth()->user()->id
            ]);

            session()->put('success', 'Vendor has been approved successfully');
            \DB::commit();

            return redirect()->to('/vendors');
        } catch (\Exception $e) {
			\DB::rollBack();
			return back()->with('error', $e->getMessage());
        }
    }
}
