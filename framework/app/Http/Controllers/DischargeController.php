<?php

namespace App\Http\Controllers;

use App\Core\MediaLib;
use Illuminate\Http\Request;
use League\Flysystem\Exception;
use App\Model\Discharge;
class DischargeController extends Controller
{
    public function index()
    {
        $only_columns = ['description'];

        $order = in_array(request('order'), $only_columns) ? request('order') : 'created_at';

        $data = Discharge::when(request()->has('search'), function ($q) {

            $q->where('description','LIKE', '%' . request()->get('search') . '%');

        })->orderBy($order ?? created_at, request('sort') ?? 'desc')

            ->paginate(request('limit') ?? 15)
            ->appends([
                'search' => request('search'),
                'sort' => request('sort'),
                'order' => request('order'),
            ]);

        return view("discharge.index", compact('data'));
    }

    public function create()
    {
        return view('discharge.create');
    }

    public function store(Request $request)
    {
        try {
            Discharge::create([
                'description' => $request->description,
                'description_kh' => $request->description_kh,
                'type' => $request->type,
                'image' => $request->image ? MediaLib::getFileNameFromInput('image') : ''
            ]);

            return redirect('discharge')->with('success' ,'Create Dish Charge Successfully');
        } catch (Exception $exception) {
            report($exception);
        }
    }

    public function edit($id)
    {
        $data=Discharge::find($id);

        return view('discharge.edit',compact('data'));
    }

    public function update(Request $request)
    {
        try {
            $request->validate([
                'description' => 'required',
                'description_kh' => 'required',
            ]);

            Discharge::where('id', $request->id)
                ->update(['description' => $request->description,
                    'description_kh' => $request->description_kh,
                    'image' => $request->image ? MediaLib::getFileNameFromInput('image') :$request->image_hidden,
                    'type' =>$request->type
                ]);

            return redirect('/discharge')->with('success','Update Dish Charge successfully ');
        } catch (Exception $exception) {
            report($exception);
        }
    }

    public function destroy($id)
    {
        try {
            Discharge::where('id', $id)->delete();
            return redirect('discharge')->with('success', 'Dish Charge is deleted!');
        } catch (Exception $exception) {
            report($exception);
        }
    }
}
