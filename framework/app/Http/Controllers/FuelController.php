<?php

namespace App\Http\Controllers;
use App\Model\CustomerLocation;
use App\Model\Delivery;
use App\Model\User;
use App\Model\VehicleModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Model\Fuel;
use League\Flysystem\Exception;

class FuelController extends Controller
{
    public function index()
    {

        $only_columns = ['vehicles.license_plate'];

        $order = in_array(request('order'), $only_columns) ? request('order') : 'fuels.created_at';

        $data['data'] =Fuel::select('*', 'fuels.id as id')
        ->join('vehicles','vehicles.id', '=','fuels.vehicle_id')
            ->with('creator', 'checker', 'approver')
            ->when(filled(request('search')), function ($q) {
                $q->whereHas('vehicle', function ($q) {

                    $q->where('license_plate', 'LIKE', '%' . request('search') . '%');
                });
            })
            ->orderBy($order, request('sort') ?? 'desc')
            ->paginate(request('limit') ?? 15)
            ->appends([
                'search' => request('search'),
                'sort' => request('sort'),
                'order' => request('order'),
            ]);
        return view('fuel.index', $data);
    }

    public function create()
    {
        $data['deliveries']= Delivery::with('orders')->has('orders')->where('status', '<>', 'preparation')->doesntHave('fuel')->get()
                                        ->map(function($delivery) {
                                            $customer_locations = CustomerLocation::whereIn('id', $delivery->orders->pluck('customer_location_id'))->get();
                                            
                                            return (object) [
                                                'id' => $delivery->id,                                                'id' => $delivery->id,
                                                'vehicle_id' => $delivery->vehicle_id,
                                                'km' => $customer_locations->sortByDesc('km')->first()->km ?? 0,
                                                'mission_allowance' => $customer_locations->sortByDesc('mission_allowance')->first()->mission_allowance  ?? 0,
                                            ];
                                        });

        $vehicle_ids=array_column($data['deliveries']->toArray(), 'vehicle_id');

        $data['vehicles'] = VehicleModel::whereIn('id', $vehicle_ids)->whereIn_service("1")->get();

        $data['users']=User::with('roles')->get();

        return view('fuel.create', $data);
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'fuel_for_mission' => 'required',
                'pump_required' => 'required',
                'vehicle_id' => 'required',
                'delivery_id' => 'required',
            ]);

            DB::beginTransaction();
            if ($request->pump_required == '1') {
                Fuel::create([
                    'pump_consumption' => $request->pump_consumption,
                    'default_mission_allowance' => $request->default_mission_allowance,
                    'pump_built_in' => $request->pump_built_in,
                    'fuel_consumption' => $request->fuel_consumption,
                    'fuel_for_mission' => $request->fuel_for_mission,
                    'extra_mission_allowance' => $request->extra_mission_allowance,
                    'request_extra_fuel_mission' => $request->request_extra_fuel_mission,
                    'pump_required' => $request->pump_required,
                    'vehicle_id' => $request->vehicle_id,
                    'delivery_id' => $request->delivery_id,
                    'trip_distance' => $request->trip_distance,
                    'noted' => $request->noted
                ]);
            }
            else{
                Fuel::create([
                    'default_mission_allowance' => $request->default_mission_allowance,
                    'fuel_consumption' => $request->fuel_consumption,
                    'fuel_for_mission' => $request->fuel_for_mission,
                    'extra_mission_allowance' => $request->extra_mission_allowance,
                    'request_extra_fuel_mission' => $request->request_extra_fuel_mission,
                    'pump_required' => $request->pump_required,
                    'vehicle_id' => $request->vehicle_id,
                    'delivery_id' => $request->delivery_id,
                    'trip_distance' => $request->trip_distance,
                    'noted' => $request->noted
                ]);
            }
            DB::commit();
            return $this->ok();
        } catch (Exception $e) {
            DB::rollBack();
            return $this->fail('Can not add fuel', 200);
        }
    }

    public function edit($id)
    {
        $deliveries = Delivery::with('orders')->has('orders')->where('status', '<>', 'preparation')
            ->WhereDoesntHave('fuel', function ($q) use($id) {
                $q->where('id', '<>', $id);
            })
            ->get()
            ->map(function($delivery) {
                $customer_locations = CustomerLocation::whereIn('id', $delivery->orders->pluck('customer_location_id'))->get();

                return (object) [
                    'id' => $delivery->id,
                    'vehicle_id' => $delivery->vehicle_id,
                    'km' => $customer_locations->sortByDesc('km')->first()->km ?? 0,
                    'mission_allowance' => $customer_locations->sortByDesc('mission_allowance')->first()->mission_allowance  ?? 0,
                ];
            });

        $vehicle_ids=array_column($deliveries->toArray(), 'vehicle_id');

        $vehicles = VehicleModel::whereIn('id', $vehicle_ids)->whereIn_service("1")->get();


        $fuel=Fuel::find($id);
         return view('fuel.edit',['vehicles'=>$vehicles,'deliveries'=>$deliveries,'data'=>$fuel]);
    }

    public function update($id,Request $request){
        try {
            $request->validate([
                'fuel_for_mission'=> 'required',
                'pump_required'=>'required',
                'vehicle_id'=>'required',
                'delivery_id'=>'required',
                'noted'=>'required'
            ]);

            $fuel=Fuel::find($id);

            if(!$fuel) {
                return $this->fail('fuel not found');
            }
            if($request->pump_required == '1') {
                $fuel->update([
                    'pump_consumption' => $request->pump_consumption,
                    'default_mission_allowance' => $request->default_mission_allowance,
                    'pump_built_in' => $request->pump_built_in,
                    'fuel_consumption' => $request->fuel_consumption,
                    'fuel_for_mission' => $request->fuel_for_mission,
                    'extra_mission_allowance' => $request->extra_mission_allowance,
                    'request_extra_fuel_mission' => $request->request_extra_fuel_mission,
                    'pump_required' => $request->pump_required,
                    'vehicle_id' => $request->vehicle_id,
                    'delivery_id' => $request->delivery_id,
                    'trip_distance' => $request->trip_distance,
                    'noted' => $request->noted
                ]);
            }
            else {
                $fuel->update([
                    'default_mission_allowance' => $request->default_mission_allowance,
                    'fuel_consumption' => $request->fuel_consumption,
                    'fuel_for_mission' => $request->fuel_for_mission,
                    'extra_mission_allowance' => $request->extra_mission_allowance,
                    'request_extra_fuel_mission' => $request->request_extra_fuel_mission,
                    'pump_required' => $request->pump_required,
                    'vehicle_id' => $request->vehicle_id,
                    'delivery_id' => $request->delivery_id,
                    'trip_distance' => $request->trip_distance,
                    'noted' => $request->noted
                ]);
            }
            return $this->ok();
        } catch (Exception $e) {
            report($e);
            return $this->fail($e->getMessage(), 500);
        }
    }

    public function destroy($id){
        try {
            $fuel = Fuel::find($id)->delete();
            if ($fuel) {
                return redirect('fuel')->with('success', 'fuel are deleted!');
            } else {
                return redirect('fuel')->with('error', 'could not delete fuel!');
            }
        }catch (Exception $exception){
            report($exception);

        }
    }

    public function checked($id)
    {
        try {
            DB::beginTransaction();

            $data = Fuel::whereNull('checked_by')->find($id);

            if (!$data) return back()->with(['error' => 'Fuel not found.']);

            $data->update([
                'checked_by' => auth()->user()->id,
                'checked_at' => now()
            ]);

            session()->put('success', 'Fuel update status successfully!');
            DB::commit();
            return redirect()->to('/fuel/' . $id . '/edit');
        } catch (Exception $e) {
            DB::rollBack();
            return back()->with(['error' => 'Can not update fuel status!']);
        }
    }

    public function approve($id)
    {
        try {
            DB::beginTransaction();

            $data = Fuel::whereNull('approved_by')->find($id);

            if (!$data) return back()->with(['error' => ' Fuel not found!']);

            $data->update([
                'approved_by' => auth()->user()->id,
                'approved_at' => now()
            ]);

            session()->put('success', 'Fuel update status successfully!');
            DB::commit();
            return redirect()->to('/fuel/' . $id . '/edit');
        } catch (Exception $e) {
            DB::rollBack();
            return back()->with(['error' => 'Can not update fuel status!']);
        }
    }

//	public function index() {
//	    $search = request()->get('search');
//	    $sort=request()->get('sort');
//	    $q = FuelModel::where('deleted_at', null)
//            ->when(filled($search), function ($q) {
//                $q->where('id','LIKE', '%' . request()->get('search') . '%');
//            })->when(filled($sort),function ($q){
//                $q->orderBy('id', request()->get('sort'));
//            });
//        $data['data']= $q->paginate(15)
//            ->appends([
//                'search' => request('search'),
//                'sort' => request('sort'),
//                'order' => request('order'),
//            ]);
//
//		return view('fuel.index', $data);
//	}
//	public function create() {
//		$data['vehicles'] = VehicleModel::whereIn_service("1")->get();
//		$data['deliveries']=Delivery::all();
//		$data['users']=User::with('roles')->get();
//		$data['vendors'] = Vendor::where('type', 'fuel')->get();
//		return view('fuel.create', $data);
//	}
//
//	public function store(FuelRequest $request) {
//		$fuel = new FuelModel();
//		$fuel->vehicle_id = $request->get('vehicle_id');
//		$fuel->user_id = $request->get('user_id');
//		$condition = FuelModel::orderBy('id', 'desc')->where('vehicle_id', $request->get('vehicle_id'))->first();
//		// dd($condition->qty);
//		if ($condition['vehicle_id'] == $request->get('vehicle_id')) {
//
//			$fuel->start_meter = $request->get('start_meter');
//			$fuel->end_meter = "0";
//			$fuel->consumption = "0";
//			$condition->end_meter = $end = $request->get('start_meter');
//			// dd($condition->end_meter);
//			// $fuel->start_meter = $start = $request->get('start_meter');
//			// dd($condition->start_meter);
//			// dd($end); //value fetched
//			if ($request->get('qty') == 0) {
//				$condition->consumption = $con = 0;
//			} else {
//				$condition->consumption = $con = ($end - $condition->start_meter) / $condition->qty;
//			}
//			// dd($con);
//			$condition->save();
//
//		} else {
//
//			$fuel->start_meter = $request->get('start_meter');
//			$fuel->end_meter = "0";
//			$fuel->consumption = "0";
//
//		}
//		$fuel->reference = $request->get('reference');
//		$fuel->province = $request->get('province');
//		$fuel->note = $request->get('note');
//		$fuel->qty = $request->get('qty');
//		$fuel->fuel_from = $request->get('fuel_from');
//		$fuel->vendor_name = $request->get('vendor_name');
//		$fuel->cost_per_unit = $request->get('cost_per_unit');
//		$fuel->date = $request->get('date');
//		$fuel->complete = $request->get("complete");
//		$fuel->save();
//
//		$expense = new Expense();
//		$expense->vehicle_id = $request->get('vehicle_id');
//		$expense->user_id = $request->get('user_id');
//		$expense->expense_type = '8';
//		$expense->comment = $request->get('note');
//		$expense->date = $request->get('date');
//		$amount = $request->get('qty') * $request->get('cost_per_unit');
//		$expense->amount = $amount;
//		$expense->exp_id = $fuel->id;
//		$expense->save();
//		return redirect('fuel');
//	}
//
//	public function edit($id) {
//		// return $id;
//		// $data['vehicle'] = VehicleModel::whereId(2)->get();
//		$data['data'] = $data = FuelModel::whereId($id)->get()->first();
//		$data['vehicle_id'] = $data->vehicle_id;
//		$data['vendors'] = Vendor::where('type', 'fuel')->get();
//		return view('fuel.edit', $data);
//	}
//
//	public function update(FuelRequest $request) {
//		$fuel = FuelModel::find($request->get("id"));
//		// $form_data = $request->all();
//		$old = FuelModel::where('vehicle_id', $fuel->vehicle_id)->where('end_meter', $fuel->start_meter)->first();
//		if ($old != null) {
//			$old->end_meter = $request->get('start_meter');
//			$old->consumption = ($old->end_meter - $old->start_meter) / $old->qty;
//			$old->save();
//		}
//
//		$fuel->start_meter = $request->get('start_meter');
//		$fuel->reference = $request->get('reference');
//		$fuel->province = $request->get('province');
//		$fuel->note = $request->get('note');
//		$fuel->qty = $request->get('qty');
//		$fuel->fuel_from = $request->get('fuel_from');
//		$fuel->vendor_name = $request->get('vendor_name');
//		$fuel->cost_per_unit = $request->get('cost_per_unit');
//		$fuel->date = $request->get('date');
//		$fuel->complete = $request->get("complete");
//		if ($fuel->end_meter != 0) {
//			$fuel->consumption = ($fuel->end_meter - $request->get('start_meter')) / $request->get('qty');
//		}
//
//		$fuel->save();
//		$exp = Expense::where('exp_id', $request->get('id'))->where('expense_type', 8)->first();
//		if ($exp != null) {
//			$exp->amount = $request->get('qty') * $request->get('cost_per_unit');
//			$exp->save();
//		}
//		return redirect()->route('fuel.index');
//
//	}
//
//	public function destroy(Request $request) {
//		FuelModel::find($request->get('id'))->delete();
//		Expense::where('exp_id', $request->get('id'))->where('expense_type', 8)->delete();
//		return redirect()->route('fuel.index');
//	}
}
