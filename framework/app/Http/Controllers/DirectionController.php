<?php


namespace App\Http\Controllers;

use App\Model\CustomerLocation;
use App\Model\Direction;
use Illuminate\Http\Request;
use App\Http\Requests\DirectionRequest;
use Exception;
use DB;

class DirectionController extends Controller
{
    public function index()
    {
        $only_columns = ['name'];

        $order = in_array(request('order'), $only_columns) ? request('order') : 'created_at';

        $data=Direction::when(filled(request('search')), function ($q) {

            $q->where('name','LIKE', '%' . request()->get('search') . '%');

        })->orderBy($order, request('sort') ?? 'desc')

            ->paginate(request('limit') ?? 15)
            ->appends([
                'search' => request('search'),
                'sort' => request('sort'),
                'order' => request('order'),
            ]);

        return view('direction.index',compact('data'));
    }

    public function create()
    {
        return view('direction.create');
    }

    public function store(DirectionRequest $request){
        try{
            Direction::create(['name'=>$request->name,'description'=>$request->description]);
            return redirect('direction');
        }catch (Exception $exception){
            report($exception);
        }
    }

    public function edit($id)
    {
        $direction=Direction::findOrFail($id);

        $customer_locations = CustomerLocation::with('customer')->where('direction_id', $id)->get();

        return view('direction.edit',compact('direction', 'customer_locations'));
    }

    public function update(DirectionRequest $request)
    {
        try {
            DB::BeginTransaction();

            $customer_direction=Direction::find($request->id);

            if(!$customer_direction)
            {
                return redirect()->back()->withInput()->with(['error' => 'Customer not found']);
            }
            $customer_direction->update($request->only( 'name', 'description'));

            DB::commit();

            return redirect('direction');
        } catch (Exception $e) {
            DB::rollback();
            return redirect()->back()->withInput()->with(['error' => $e->getMessage()]);
        }
    }

    public function destroy(DirectionRequest $request)
    {
        Direction::where('id',$request->id)->delete();

        return redirect('direction');
    }
}