<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProvinceRequest;
use Illuminate\Http\Request;
use App\Model\Province;
use League\Flysystem\Exception;
use DB;

class ProvinceController extends Controller
{
    public function index(){ 
//        $data=Province::orderBy('created_at', 'desc')->paginate(request('limit') ?? 15);

        $only_columns = ['code','name'];

        $order = in_array(request('order'), $only_columns) ? request('order') : 'created_at';

        $data=Province::when(filled(request('search')), function ($q) {

            $q->where('name','LIKE', '%' . request()->get('search') . '%');

        })->orderBy($order, request('sort') ?? 'desc')

            ->paginate(request('limit') ?? 15)
            ->appends([
                'search' => request('search'),
                'sort' => request('sort'),
                'order' => request('order'),
            ]);
        return view('province.index',compact('data'));
    }

    public function create(){
        try {

            return view('province.create');
        }catch (Exception $exception){
            report($exception);
        }
    }

    public function store(ProvinceRequest $request){
        try {
            Province::create($request->only(['code', 'name', 'noted','name_kh']));
            return redirect('/province')->with('success', 'This Province has Created Successfully!');
        }catch (Exception $exception){
            report($exception);
        }
    }

    public function edit($id){
        try {
            $province = Province::find($id);
            if($province) {

                return view('province.edit', compact('province'));
            }
        }catch (Exception $exception){
            report($exception);
        }
    }

    public function update(ProvinceRequest $request){
        try{
            $province=Province::find($request->id);
            if($province) {
                $province->update($request->only(['code','name','noted','name_kh']));

                return redirect('/province')->with('success', 'This Province has Updated Successfully!');
            }
        }catch (Exception $exception){
            report($exception);
        }
    }

    public function approve(Request $request, $id)
    {
        try {
            DB::beginTransaction();

            $data = Province::findOrFail($id);
			
            $data->update($request->only('is_approve') + [
				'approved_by' => auth()->user()->id
			]);

            DB::commit();
            return redirect('/province')->with('success', 'This Province has Approved!');
        } catch (\Exception $e) {
            DB::rollBack();
            return self::fail($e->getMessage(), 500);
        }
    }

    public function destroy($id){
        try {
            Province::where('id', $id)->delete();

            return redirect('/province')->with('success', 'This Province has Deleted Successfully!');
        } catch (Exception $exception) {
            report($exception);
        }
    }
}
