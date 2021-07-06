<?php


namespace App\Http\Controllers;

use DB;
use Exception;
use App\Model\Direction;
use App\Model\MainRoute;
use Illuminate\Http\Request;
use App\Model\CustomerLocation;
use App\Http\Requests\DirectionRequest;

class DirectionController extends Controller
{
    public function index()
    {
        $only_columns = ['name'];

        $order = in_array(request('order'), $only_columns) ? request('order') : 'created_at';

        $data = Direction::when(filled(request('name')), function ($q) {
            $q->where('name','LIKE', '%' . request()->get('name') . '%');
        })
        ->when(filled(request('region')), function ($q) {
            $q->where('region','LIKE', '%' . request()->get('region') . '%');
        })
        ->orderBy($order, request('sort') ?? 'desc')

            ->paginate(request('limit') ?? 15)
            ->appends([
                'name' => request('name'),
                'region' => request('region'),
                'sort' => request('sort'),
                'order' => request('order'),
            ]);

        return view('direction.index',compact('data'));
    }

    public function create()
    {
        $main_roads = MainRoute::select('id', 'name')->get();

        return view('direction.create', compact('main_roads'));
    }

    public function store(DirectionRequest $request){
        try{
            $direction = Direction::create([
                'name' => $request->name,
                'region' => $request->region,
                'main_route_id' => $request->main_route_id,
                'description' => $request->description
                ]);

            return $this->ok($direction);
        }catch (Exception $e){
            report($e);
            return $this->fail($e->getMessage(), 500);
        }
    }

    public function edit($id)
    {
        $direction = Direction::find($id);
        if(!$direction) {
            return $this->showNotFound();
        }

        $main_roads = MainRoute::select('id', 'name')->get();
        // $customer_locations = CustomerLocation::with('customer')->where('direction_id', $id)->get();

        return view('direction.edit', compact('direction', 'main_roads'));
    }

    public function update(DirectionRequest $request)
    {
        try {
            DB::BeginTransaction();

            $direction = Direction::find($request->id);
            if(!$direction) {
                return $this->showNotFound();
            }
            $request->merge(['status' => 'pending']);

            $direction->update($request->only(
                'name', 
                'main_route_id',
                'region',
                'description',
                'status'
            ));

            DB::commit();

            return $this->ok($direction);
        } catch (Exception $e) {
            DB::rollback();
            return $this->fail($e->getMessage(), 500);
        }
    }

    public function destroy(Request $request)
    {
        $direction = Direction::find($request->id);
        if(!$direction) {
            return $this->showNotFound();
        }
        $direction->delete();
        session()->put('success', 'Route has been deleted');

        return redirect('direction');
    }

    public function approve(Request $request, $id)
    {
        try {
            \DB::beginTransaction();

            $data = Direction::find($id);

            if(!$data) {
                return $this->showNotFound();
            }

            $data->update([
                'status' => 'approved',
                'approved_by' => auth()->user()->id
            ]);

            session()->put('success', 'Route has been approved successfully');
            \DB::commit();

            return redirect()->to('/direction');
        } catch (\Exception $e) {
            \DB::rollBack();

            return back()->with('error', $e->getMessage());
        }
    }
}