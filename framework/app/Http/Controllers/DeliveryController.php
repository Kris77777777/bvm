<?php
namespace App\Http\Controllers;

use DB;
use Exception;
use App\Model\User;
use App\Model\Order;
use App\Core\DateLib;
use App\Model\Driver;
use App\Model\Product;
use App\Model\Delivery;
use App\Model\Tracking;
use App\Model\Direction;
use App\Model\MainRoute;
use App\Model\TripIssue;
use App\Model\Compartment;
use App\Model\VehicleModel;
use App\Core\NotificationLib;
use App\Model\CanceledDelivery;
use App\Model\NotificationUser;
use App\Model\DriverVehicleModel;
use App\Model\ProductInventoryTracking;
use App\Http\Requests\DeliveryStoreRequest;
use App\Http\Requests\Delivery\StoreConfirmDeliveryRequest;

class DeliveryController extends Controller
{
    public function index()
    {
        $only_columns = ['deliveries.id','vehicles.license_plate','directions.name'];

        $order = in_array(request('order'), $only_columns) ? request('order') : 'deliveries.created_at';

        $data = Delivery::listAdmin([
            'vehicle' => request('vehicle') ?? '',
            'status' => request('status') ?? '',
            'order' => $order,
            'sort' => request('sort') ?? 'desc'
        ]);

        $vehicles = VehicleModel::withCount('compartments')
            ->with('driver', 'compartments')
            ->when(!request('show_all_vehicles'), function ($q) {
                $q->whereHas('compartments', function ($q) {
                    $q->where('is_booked', '<>', 1);
                });
            })
            ->orderBy('compartments_count', 'desc')
            ->get();

        $all_vehicles = VehicleModel::all();

        $states = (object) config('delivery.states');

        return view('delivery.index', compact('data', 'vehicles', 'states', 'all_vehicles'));
    }

    public function create()
    {
        $directions = MainRoute::with('routes')->get();
        $products = Product::select('id', 'name', 'qty', 'reserved_qty')
                    ->with('inventory_trackings')
                    ->get()
                    ->map(function($product) {
                        $available_qty = $product->qty - $product->inventory_trackings->sum('qty') - $product->reserved_qty;
                        return [
                            'id' => $product->id,
                            'name' => $product->name,
                            'available_qty' => $available_qty
                        ];
                    });

        $drivers = Driver::all(['id', 'first_name', 'last_name', 'vehicle_id'])
                    ->map(function ($driver){
                        return (object) [
                            'id' => $driver->id,
                            'name' => $driver->first_name.' '.$driver->last_name,
                            'vehicle_id' => $driver->vehicle_id ?? ''
                        ];
                    });

        $vehicles = VehicleModel::with('compartments')
                            ->whereHas('driver')
                            ->has('compartments')
                            ->get()
                            ->map(function ($vehicle) {
                                return $vehicle->only('id', 'plate_number') + [
                                    'compartments' => $vehicle->compartments->map(function ($compartment) {
                                        return $compartment->only('id', 'name', 'amount') + [
                                            'is_selected' => false
                                        ];
                                    })
                                ];
                            });

        $orders = Order::with('booking', 'compartment.vehicle', 'product')
                                                    ->whereHas('booking', function ($q) {
                                                        $q->where('status', 'approved');
                                                    })
                                                    ->whereNull('delivery_id')
                                                    ->get()
                                                    ->map(function ($order) {
                                                        return $order->only('booking_id', 'compartment_id', 'product_id') + [
                                                            'main_direction_id' => $order->direction_id ?? '',
                                                            'direction' => $order->location->route->name ?? null,
                                                            'station_name' => $order->location->name ?? null,
                                                            'vehicle_id' => $order->compartment->vehicle->id ?? null,
                                                            'compartment_name' => $order->compartment->name ?? null,
                                                            'compartment_amount' => $order->compartment->amount ?? null,
                                                            'product_name' => $order->product->name ?? null,
                                                            'booking_date' => formatDate($order->booking->created_at ?? null),
                                                            'expect_delivery_date' => formatDate($order->booking->expect_delivery_date ?? null),
                                                            'customer_name' => $order->location->customer->name ?? null,
                                                            'status' => $order->status
                                                        ];
                                                    });

        $vehicles_availability = VehicleModel::withCount('compartments')
            ->with('driver', 'compartments')
            ->orderBy('compartments_count', 'desc')
            ->get();

        return view('delivery.create', compact(
                'directions', 
                'orders', 
                'vehicles', 
                'vehicles_availability',
                'products',
                'drivers'));
    }

    public function store(DeliveryStoreRequest $request)
    {
        try {
            DB::BeginTransaction();
            $vehicle = VehicleModel::where('id', $request->vehicle_id)->first();

            $delivery = Delivery::create([
                'vehicle_id' => $request->vehicle_id,
                'driver_id' => $request->driver_id ?? '',
                'product_id' => $request->product_id ?? '',
                'delivery_date' => checkValidDate($request->delivery_date) ? DateLib::convertDateFromString($request->delivery_date) : '',
                'expect_return_date' => checkValidDate($request->expect_return_date) ? DateLib::convertDateFromString($request->expect_return_date) : '',
                'description' => $request->description,
                'second_driver_id'=> $request->second_driver_id,
                'second_driver_mission_allowance' => $request->second_driver_mission_allowance,
                'fuel_for_mission' => $request->fuel_for_mission,
                'mission_allowance' => $request->mission_allowance,
                'trip_order' => $request->trip_order,
                'expect_complete_delivery_date' => checkValidDate($request->expect_complete_delivery_date) ? DateLib::convertDateFromString($request->expect_complete_delivery_date) : '',
                'seal_number' => $request->seal_number ?? '',
                'delivery_note' => $request->delivery_note ?? '',
                'custom_delivery_note' => $request->custom_delivery_note ?? ''
            ]);

            //Product tracking
            $product_inventory_trackings = [];
            if($request->fuel_for_mission > 0) {
                $product = Product::find($request->product_id);
                $available_qty = $product->qty - ($product->total_booked_qty + $product->reserved_qty);
                if($request->fuel_for_mission > $available_qty) {

                    return $this->fail('Product is not enough stock (' . $product->name . ').');
                } 
                $mission_qty = $request->fuel_for_mission + $product->mission_qty;
                $product->update([
                    'mission_qty' => $mission_qty
                ]);

                $product_inventory_trackings[] = [
                    'product_id' => $request->product_id,
                    'qty' => -$request->fuel_for_mission,
                    'note' => 'From mission allowance of delivery id:' . $delivery->id,
                    'is_can_confirm' => 0,
                    'able_id' => $delivery->id,
                    'able_type' => Delivery::class
                ];

                ProductInventoryTracking::insert($product_inventory_trackings);
            }

            foreach ($request->selected_orders as $order) {
                $order = Order::where('booking_id', $order['booking_id'])->where('compartment_id', $order['compartment_id'])->whereNull('delivery_id')->first();

                if(!$order) {
                    return $this->fail('Booking is already delivered.', 200);
                }

                $selected_compartment = Compartment::withTrashed()->select('amount')->find($order->compartment_id);
                
                if(!$selected_compartment) return $this->fail('Cannot find compartment match order amount.', 200);

                $compartment = Compartment::select('id')
                                        ->where('vehicle_id', $request->vehicle_id)
                                        ->where('amount', $selected_compartment->amount)
                                        ->first();
                                    
                if(!$compartment) return $this->fail('Cannot find compartment match order amount.', 200);

                Order::where('booking_id', $order->booking_id)
                                    ->where('compartment_id', $order->compartment_id)
                                    ->update(['delivery_id' => $delivery->id, 'delivery_compartment_id' => $compartment->id]);

                $direction_id = $order->direction_id;
            }

            if(!isset($direction_id)) return $this->fail('Cannot found direction for delivery.', 200);

            $delivery->update(['direction_id' => $direction_id]);

            $delivery->trackings()->create([
                'user_id' => auth()->user()->id,
                'user_type' => User::class,
                'message' => 'delivery.created'
            ]);

            $user_ids = User::getIdsWhereHasPermission('notification', 'delivery', auth()->user()->manager_id);
            if($user_ids->isNotEmpty()) {
                $data = [
                    'title' => [
                        'en' => 'New Delivery'
                    ],
                    'message' => [
                        'en' => 'New Delivery Requested from ' . auth()->user()->name
                    ]
                ];

                // NotificationLib::createAndSend('user', $user_ids->toArray(), $data, 'delivery', $delivery->id);
            }

            DB::commit();
            return $this->ok();
        } catch (Exception $e) {
            DB::rollback();
            report($e);
            return $this->fail($e->getMessage(), 500);
        }
    }

    public function detail()
    {
        return view('delivery.detail');
    }

    public function edit($id)
    {
        $data = Delivery::with('issues.trip_issue', 'issues.user', 'issues.trip_issue')
                ->find($id);

        if(!$data) {
            return $this->showNotFound();
        }

        $directions = MainRoute::with('routes')->get();
        $products = Product::select('id', 'name')->whereStatus('approved')->get();

        $trip_issues = TripIssue::all(['id', 'name', 'icon']);

        $drivers = Driver::all(['id', 'first_name', 'last_name', 'vehicle_id'])
                    ->map(function ($driver){
                        return (object) [
                            'id' => $driver->id,
                            'name' => $driver->first_name.' '.$driver->last_name,
                            'vehicle_id' => $driver->vehicle_id ?? ''
                        ];
                    });

        $vehicles = VehicleModel::with('compartments')
                    ->whereHas('driver')
                    ->has('compartments')
                    ->get()
                    ->map(function ($vehicle) {
                        return $vehicle->only('id', 'plate_number') + [
                            'compartments' => $vehicle->compartments->map(function ($compartment) {
                                return $compartment->only('id', 'name', 'amount') + [
                                    'is_selected' => false
                                ];
                            })
                        ];
                    });

        $orders = Order::with('booking', 'compartment.vehicle', 'product', 'customer_location.direction', 'customer_location.customer', 'trackings.user')
                                                    ->where(function ($q) use ($id) {
                                                        $q
                                                            ->whereHas('booking', function ($q) use ($id) {
                                                                $q->where('bookings.status', 'confirmed');
                                                            })
                                                            ->whereNull('delivery_id')
                                                            ->orWhere('delivery_id', $id);
                                                    })
                                                    ->get()
                                                    ->map(function ($order) {
                                                        return $order->only('booking_id', 'compartment_id', 'product_id') + [
                                                            'main_direction_id' => $order->direction_id ?? '',
                                                            'direction' => $order->location->route->name ?? null,
                                                            'station_name' => $order->location->name ?? null,
                                                            'vehicle_id' => $order->compartment->vehicle->id ?? null,
                                                            'compartment_name' => $order->compartment->name ?? null,
                                                            'compartment_amount' => $order->compartment->amount ?? null,
                                                            'product_name' => $order->product->name ?? null,
                                                            'booking_date' => formatDate($order->booking->created_at ?? null),
                                                            'expect_delivery_date' => formatDate($order->booking->expect_delivery_date ?? null),
                                                            'customer_name' => $order->location->customer->name ?? null,
                                                            'status' => $order->status
                                                        ];
                                                    });

        if($data->status == 'canceled') {
            $query = CanceledDelivery::query();
        } else {
            $query = Order::query();
        }

        $selected_orders = $query->with('booking', 'compartment.vehicle', 'product', 'customer_location.direction', 'customer_location.customer', 'trackings', 'issues.user', 'issues.trip_issue')
                                                ->where('delivery_id', $id)
                                                ->get()
                                                ->map(function ($order)  use ($data) {
                                                    $compartment_amount = in_array($data->status, ['preparation']) ? $order->compartment->amount : $order->amount;

                                                    return $order->only('booking_id', 'compartment_id', 'product_id') + [
                                                            'id' => $order->id ?? null,
                                                            'main_direction_id' => $order->direction_id,
                                                            'direction' => $order->location->route->name ?? null,
                                                            'station_name' => $order->location->name ?? null,
                                                            'vehicle_id' => $order->compartment->vehicle->id ?? null,
                                                            'compartment_name' => $order->compartment->name ?? null,
                                                            'compartment_amount' => $compartment_amount,
                                                            'product_name' => $order->product->name ?? null,
                                                            'booking_date' => formatDate($order->booking->booking_date ?? null),
                                                            'expect_delivery_date' => formatDate($order->booking->expect_delivery_date ?? null),
                                                            'customer_name' => $order->booking->customer->name ?? null,
                                                            'status' => $order->status,
                                                            'trackings' => optional($order->trackings)->map(function($item) {
                                                                return $item->only('message', 'note') + [
                                                                        'created_at' => $item->created_at->format('Y-m-d h:i:s'),
                                                                        'user' => $item->user->name ?? null
                                                                    ];
                                                            }),
                                                            'issues' => $order->issues->map(function($item) {
                                                                return $item->only('note') + [
                                                                    'created_at' => $item->created_at->format('Y-m-d h:i:s'),
                                                                    'trip_issue' => optional($item->trip_issue)->only('icon', 'name'),
                                                                    'user' => optional($item->user)->only('name'),
                                                                ];
                                                            })
                                                        ];
                                                });

        $vehicles_availability = VehicleModel::withCount('compartments')
            ->with('driver', 'compartments')
            ->orderBy('compartments_count', 'desc')
            ->get();

        $trackings = Tracking::with('user')
                            ->where('trackingable_id', $data->id)
                            ->where('trackingable_type', Delivery::class)
                            ->get();

        NotificationUser::read('delivery', $data->id);

        return view('delivery.edit', compact(
                'data', 
                'directions', 
                'orders', 
                'vehicles', 
                'selected_orders', 
                'trip_issues', 
                'vehicles_availability', 
                'trackings', 
                'trip_issues',
                'products',
                'drivers'));
    }

    public function update($id, DeliveryStoreRequest $request)
    {
        try {
            DB::beginTransaction();

            $delivery = Delivery::where('status', 'preparation')->find($id);

            if(!$delivery) {
                return $this->showNotFound();
            }

            Order::where('delivery_id', $id)->update(['delivery_id' => null]);
            foreach ($request->selected_orders as $order) {
                $order = Order::with('customer_location')
                                ->where('booking_id', $order['booking_id'])
                                ->where('compartment_id', $order['compartment_id'])
                                ->where(function ($q) use ($id) {
                                    $q->whereNull('delivery_id')
                                        ->orWhere('delivery_id', $id);
                                })
                                ->first();

                if(!$order) {
                    return $this->fail('Booking is already delivery.', 200);
                }

                $selected_compartment = Compartment::withTrashed()->select('amount')->find($order->compartment_id);

                if(!$selected_compartment) return $this->fail('Cannot find compartment match order amount.', 200);

                $compartment = Compartment::select('id')
                                            ->where('vehicle_id', $request->vehicle_id)
                                            ->where('amount', $selected_compartment->amount)
                                            ->first();

                if(!$compartment) return $this->fail('Cannot find compartment match order amount.', 200);

                Order::where('booking_id', $order->booking_id)
                    ->where('compartment_id', $order->compartment_id)
                    ->update([
                        'delivery_id' => $id, 
                        'delivery_compartment_id' => $compartment->id
                    ]);

                $direction_id = $order->direction_id;
            }

            if(!isset($direction_id)) return $this->fail('Cannot found direction for delivery.', 200);

            $delivery->update([
                'vehicle_id' => $request->vehicle_id,
                'driver_id' => $vehicle->driver->id ?? null,
                'delivery_date' => checkValidDate($request->delivery_date) ? DateLib::convertDateFromString($request->delivery_date) : '',
                'expect_return_date' => checkValidDate($request->expect_return_date) ? DateLib::convertDateFromString($request->expect_return_date) : '',
                'description' => $request->description,
                'second_driver_id'=> $request->second_driver_id,
                'second_driver_mission_allowance' => $request->second_driver_mission_allowance,                
                'mission_allowance' => $request->mission_allowance,
                'trip_order' => $request->trip_order,
                'expect_complete_delivery_date' => checkValidDate($request->expect_complete_delivery_date) ? DateLib::convertDateFromString($request->expect_complete_delivery_date) : '',
                'seal_number' => $request->seal_number ?? '',
                'delivery_note' => $request->delivery_note ?? '',
                'custom_delivery_note' => $request->custom_delivery_note ?? ''
            ]);

            //Product tracking block
            if($delivery->product_trackings) {
                $delivery->product_trackings()->delete();
            }
            $product_inventory_trackings = [];
            //Calculate stock for fuel mission
            if($delivery->product_id != $request->product_id) {
                $product = Product::find($delivery->product_id);
                $mission_qty = $product->mission_qty - $delivery->fuel_for_mission;
                if($product) {
                    $product->update([
                        'mission_qty' => $mission_qty
                    ]);

                    $delivery->update([
                        'fuel_for_mission' => 0
                    ]);
                } 
            }

            if($request->product_id){
                $product = Product::find($request->product_id);

                //Stock calculation block
                $available_qty = $product->qty - ($product->total_booked_qty + $product->reserved_qty);
                if($request->fuel_for_mission > $available_qty) {

                    return $this->fail('Product is not enough stock (' . $product->name . ').');
                } 

                $mission_qty = $product->mission_qty + ($request->fuel_for_mission - $delivery->fuel_for_mission);
                
                $product->update([
                    'mission_qty' => $mission_qty
                ]);

                $product_inventory_trackings[] = [
                    'product_id' => $request->product_id,
                    'qty' => -$request->fuel_for_mission,
                    'note' => 'From mission allowance of delivery id:' . $delivery->id,
                    'is_can_confirm' => 0,
                    'able_id' => $delivery->id,
                    'able_type' => Delivery::class
                ];

                ProductInventoryTracking::insert($product_inventory_trackings);
            }

            $delivery->update([
                'fuel_for_mission' => $request->fuel_for_mission ? $request->fuel_for_mission : 0,
                'product_id' => $request->product_id
            ]);

            DB::commit();
            return $this->ok();
        } catch (Exception $e) {
            DB::rollback();
            report($e);
            return $this->fail($e->getMessage(), 500);
        }
    }

    public function confirmDelivery(StoreConfirmDeliveryRequest $request, $id)
    {
        try{
            DB::beginTransaction();
            $delivery = Delivery::whereIn('status', ['preparation', 'approved'])->find($id);

            if(!$delivery) {
                return $this->showNotFound();
            }

            if($delivery->status == 'preparation' && $delivery->compartments->count() != $delivery->vehicle->compartments->count()) {
                return $this->fail('Truck ' . $delivery->vehicle->license_plate . ' has ' . $delivery->vehicle->compartments->count() . ' compartments please fill all compartments or approve to delivery', 200);
            }

            $orders = Order::where('delivery_id', $delivery->id)->get();

            foreach ($orders as $order) {
                $order->update([
                    'amount' => Compartment::withTrashed()->find($order->compartment_id)->amount
                ]);
            }

            $delivery->update([
                'status' => 'confirmed',
                'seal_number' => $request->seal_number,
                'delivery_note' => $request->delivery_note,
                'custom_delivery_note' => $request->custom_delivery_note
            ]);

            $delivery->trackings()->create([
                'user_id' => auth()->user()->id,
                'user_type' => User::class,
                'message' => 'delivery.confirmed'
            ]);

            $user_ids = array($delivery->driver_id);
            if($user_ids) {
                $data = [
                    'title' => [
                        'kh' => config('notification.template.kh.confirm_delivery.title')
                    ],
                    'message' => [
                        'kh' => config('notification.template.kh.confirm_delivery.content'). $delivery->main_direction->name ?? ''
                    ]
                ];

                NotificationLib::createAndSend('driver', $user_ids, $data, 'delivery', $delivery->id);
            }

            DB::commit();

            return $this->ok('');
        }catch (Exception $exception){
            DB::rollback();
            report($exception);
            return $this->fail('Cannot confirm delivery');
        }
    }

    public function approveDelivery($id)
    {
        try{
            DB::beginTransaction();
            $delivery = Delivery::where('status', 'preparation')->find($id);

            if(!$delivery) {
                return $this->showNotFound();
            }

            $delivery->update(['status' => 'approved']);

            $delivery->trackings()->create([
                'user_id' => auth()->user()->id,
                'user_type' => User::class,
                'message' => 'delivery.approved'
            ]);

            DB::commit();
            return redirect()->to('delivery');
        }catch (Exception $exception){
            DB::rollback();
            report($exception);
            return back()->with('error', 'Cannot approve delivery');
        }
    }

    public function cancelDelivery($id)
    {
        try {
            DB::beginTransaction();

            $delivery = Delivery::where('status','preparation')->find($id);

            if(!$delivery) {
                return $this->showNotFound();
            }

            $delivery->update(['status'=>'canceled']);

            $delivery->trackings()->create([
                'user_id' => auth()->user()->id,
                'user_type' => User::class,
                'message' => 'delivery.canceled'
            ]);

            $orders = Order::where('delivery_id', $id)->get();

            $data = [];

            foreach ($orders as $order) {
                $data[] = $order->only('booking_id', 'product_id', 'customer_location_id', 'delivery_id') + ['compartment_id' => $order->delivery_compartment_id];
            }

            CanceledDelivery::insert($data);

            Order::where('delivery_id', $id)->update([
                'delivery_id' => null,
                'delivery_compartment_id' => null
            ]);
            DB::commit();
            return $this->ok();
        } catch (Exception $exception)
        {
            DB::rollback();
            report($exception);
            return $this->fail('Cannot cancel delivery');
        }
    }

    public function startDelivery($id)
    {
        try {
            DB::beginTransaction();

            $delivery = Delivery::with('compartments', 'vehicle.compartments', 'bookings')
                                ->where('status', 'confirmed')->find($id);

            if(!$delivery) {
                return $this->showNotFound();
            }

            $product_inventory_trackings = ProductInventoryTracking::whereIn('able_id', $delivery->bookings->pluck('pivot.id'))
                                    ->where('able_type', Order::class)->where('status', 'pending');

            foreach ($product_inventory_trackings->get() as $product_inventory_tracking) {
                $product = $product_inventory_tracking->product;

                if($product) {
                    $product->update([
                        'qty' => $product->qty + $product_inventory_tracking->qty
                    ]);
                }
            }

            $product_inventory_trackings->update([
                'status' => 'confirmed'
            ]);

            $delivery->orders()->update([
                'status' => 'in_progress',
                'start_date' => now()
            ]);

            $delivery->update(['status' => 'start_delivery']);

            $delivery->trackings()->create([
                'user_id' => auth()->user()->id,
                'user_type' => User::class,
                'message' => 'delivery.start'
            ]);

            session()->put('success', 'Start delivery successfully');

            DB::commit();
            return redirect()->to('delivery');
        } catch (Exception $e) {
            DB::rollback();
            report($e);
            session()->put('error', 'Cannot start delivery');
            return redirect()->to('delivery');
        }
    }

    public function completeDelivery($id)
    {
        try {
            DB::beginTransaction();
            $delivery = Delivery::whereStatus(config('delivery.status.start_delivery'))
                        ->find($id);

            if(!$delivery) {
                return $this->showNotFound();
            }

            $delivery->update(['status' => config('delivery.status.completed')]);

            $delivery->trackings()->create([
                'message' => 'delivery.completed'
            ]);

            $delivery->vehicle()->update([
                'travel_status' => config('vehicle.status.return')
            ]);

            $delivery->compartments()->update([
                'is_booked' => false
            ]);

            $delivery->orders()->update([
                'status' => config('delivery.status.completed')
            ]);
            DB::commit();

            return redirect()->to('delivery')->with('success', 'Delivery has been completed successful.');
        } catch (Exception $e) {
            session()->put('error', 'Cannot complete delivery');
            return redirect()->to('delivery');
        }
    }
}
