<?php
namespace App\Http\Controllers;

use Exception;
use App\Model\User;
use App\Model\Order;
use App\Core\DateLib;
use App\Model\Driver;
use App\Model\Booking;
use App\Model\Product;
use App\Model\Delivery;
use App\Model\Tracking;
use App\Model\MainRoute;
use App\Model\TripIssue;
use App\Model\Compartment;
use App\Model\VehicleModel;
use App\Core\NotificationLib;
use App\Model\CanceledDelivery;
use App\Model\NotificationUser;
use App\Model\ProductInventoryTracking;
use App\Http\Requests\DeliveryStoreRequest;
use App\Model\Issue;
use Illuminate\Support\Facades\DB;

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
        $products = Product::approved()
                    ->select('id', 'name', 'qty', 'reserved_qty', 'total_booked_qty', 'mission_qty')
                    ->with('inventory_trackings')
                    ->get()
                    ->map(function($product) {
                        // $available_qty = $product->qty - ($product->total_booked_qty + $product->reserved_qty + $product->mission_qty);
                        $available_qty = $product->qty - ($product->booked_qty + $product->reserved_qty);
                        return [
                            'id' => $product->id,
                            'name' => $product->name,
                            'available_qty' => $available_qty
                        ];
                    });

        $drivers = Driver::approved()
                    ->select('id', 'first_name', 'last_name', 'vehicle_id')
                    ->get()
                    ->map(function ($driver){
                        return (object) [
                            'id' => $driver->id,
                            'name' => $driver->first_name.' '.$driver->last_name,
                            'vehicle_id' => $driver->vehicle_id ?? ''
                        ];
                    });

        $vehicles = VehicleModel::with(['compartments' => function($q) {
                                return $q->approved();
                            }])
                            ->whereHas('driver')
                            ->approved()
                            ->has('compartments')
                            ->notUnderMaintenance()
                            // ->availableDelivery()
                            ->get()
                            ->map(function ($vehicle) {
                                return $vehicle->only('id', 'vehicle_model') + [
                                    'fuel_consumption_rate' => $vehicle->fuel_consumption_rate ?? 0,
                                    'compartments' => $vehicle->compartments->map(function ($compartment) {
                                        return $compartment->only('id', 'name', 'amount') + [
                                            'is_selected' => false
                                        ];
                                    })
                                ];
                            });

        $bookings = Booking::approved()
                    ->with('orders')
                    ->withCount('orders')
                    ->orderBy('created_at', 'asc')
                    ->get();
                            

        $orders = Order::with('booking', 'compartment.vehicle', 'product')
                    ->whereHas('booking', function ($q) {
                        $q->where('status', 'approved')
                            ->where('expect_delivery_date', '>=', date('Y-m-d'));
                    })
                    ->whereNull('delivery_id')
                    ->get()
                    ->map(function ($order) {
                        return $order->only('booking_id', 'compartment_id', 'product_id') + [
                            'main_direction_id' => $order->direction_id ?? '',
                            'direction' => $order->location->route->name ?? null,
                            'station_name' => $order->location->name ?? null,
                            'mission_allowance' => $order->location->mission_allowance ?? 0,
                            'distance' => $order->location->distance ?? 0,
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
                                ->approved()
                                ->orderBy('compartments_count', 'desc')
                                ->get();

        return view('delivery.create', compact(
                'directions', 
                'orders', 
                'bookings',
                'vehicles', 
                'vehicles_availability',
                'products',
                'drivers'));
    }

    public function store(DeliveryStoreRequest $request)
    {
        try {
            DB::BeginTransaction();
            $vehicle = VehicleModel::where('id', $request->vehicle_id)->notUnderMaintenance()->first();
            if (!$vehicle) {
                return $this->fail('The selected vehicle is under maintenance.', 200);
            }
            
            if(count($request->selected_orders) < 1 && !isset($request->description)) return $this->fail('Input why no order is selected in the description.', 200);

            $delivery = Delivery::create([
                'vehicle_id' => $request->vehicle_id,
                'driver_id' => $request->driver_id ?? '',
                'product_id' => $request->product_id ?? '',
                'delivery_date' => checkValidDate($request->delivery_date) ? DateLib::convertDateFromString($request->delivery_date) : null,
                'expect_return_date' => checkValidDate($request->expect_return_date) ? DateLib::convertDateFromString($request->expect_return_date) : null,
                'description' => $request->description,
                'second_driver_id'=> $request->second_driver_id,
                'second_driver_mission_allowance' => $request->second_driver_mission_allowance ?? 0,
                'fuel_for_mission' => $request->fuel_for_mission??0,
                'mission_allowance' => $request->mission_allowance??0,
                'additional_km' => $request->additional_km??0,
                'additional_fuel_for_mission' => $request->additional_fuel_for_mission??0,
                'fuel_for_in_city' => $request->fuel_for_in_city??0,
                'fuel_for_pumping' => $request->fuel_for_pumping??0,
                'additional_mission_allowance' => $request->additional_mission_allowance??0,
                'trip_order' => $request->trip_order??0,
                'expect_complete_delivery_date' => checkValidDate($request->expect_complete_delivery_date) ? DateLib::convertDateFromString($request->expect_complete_delivery_date) : null,
                'seal_number' => $request->seal_number ?? '',
                'delivery_note' => $request->delivery_note ?? '',
                'custom_delivery_note' => $request->custom_delivery_note ?? ''
            ]);

            //Product tracking
            $product_inventory_trackings = [];
            if($request->fuel_for_mission > 0) {
                $product = Product::find($request->product_id);
                // $available_qty = $product->qty - ($product->total_booked_qty + $product->reserved_qty);
                $available_qty = $product->qty - ($product->booked_qty + $product->reserved_qty);
                if($request->fuel_for_mission > $available_qty)
                {
                    return $this->fail("Product(" . $product->name . ") doesn't have enough stock.", 200);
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

            // if(!isset($direction_id)) return $this->fail('Cannot found direction for delivery.', 200);

            if(isset($request->direction_id)) {
                $delivery->update(['direction_id' => $request->direction_id]);
            }
    
            $delivery->trackings()->create([
                'user_id' => auth()->user()->id,
                'user_type' => User::class,
                'message' => 'delivery.created'
            ]);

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
        $data = Delivery::with('issues')
                ->find($id);

        if(!$data) {
            return $this->showNotFound();
        }

        $bookings = Booking::approved()
                    ->with('orders')
                    ->withCount('orders')
                    ->orderBy('created_at', 'asc')
                    ->get();

        $directions = MainRoute::with('routes')->get();
        $products = Product::select('id', 'name')->approved()->get();

        $trip_issues = TripIssue::all(['id', 'name', 'icon']);

        $drivers = Driver::approved()
                    ->select('id', 'first_name', 'last_name', 'vehicle_id')
                    ->get()
                    ->map(function ($driver){
                        return (object) [
                            'id' => $driver->id,
                            'name' => $driver->first_name.' '.$driver->last_name,
                            'vehicle_id' => $driver->vehicle_id ?? ''
                        ];
                    });

        $vehicles = VehicleModel::with(['compartments' => function($q) {
                        return $q->approved();
                    }])
                    ->approved()
                    ->notUnderMaintenance($data->vehicle_id)
                    // ->availableDelivery($data->vehicle_id)
                    ->whereHas('driver')
                    ->has('compartments')
                    ->get()
                    ->map(function ($vehicle) {
                        return $vehicle->only('id', 'vehicle_model') + [
                            'fuel_consumption_rate' => $vehicle->fuel_consumption_rate ?? 0,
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
                    ->get()
                    ->map(function ($order) {
                        return $order->only('id', 'booking_id', 'compartment_id', 'product_id') + [
                            'main_direction_id' => $order->direction_id ?? '',
                            'direction' => $order->location->route->name ?? null,
                            'station_name' => $order->location->name ?? null,
                            'mission_allowance' => $order->location->mission_allowance ?? 0,
                            'distance' => $order->location->distance ?? 0,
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
                        'distance' => $order->location->distance ?? 0,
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

        $vehicles_availability = VehicleModel::approved()
                                ->withCount('compartments')
                                ->with('driver', 'compartments')
                                ->orderBy('compartments_count', 'desc')
                                ->get();

        $trackings = Tracking::with('user')
                            ->where('trackingable_id', $data->id)
                            ->where('trackingable_type', Delivery::class)
                            ->get();

        NotificationUser::read('delivery', $data->id);
        $issue = Issue::all()->where('from_id',$id);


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
                'bookings',
                'drivers',
                'issue'));
    }

    public function update($id, DeliveryStoreRequest $request)
    {
        try {
            DB::beginTransaction();

            // $delivery = Delivery::where('status', 'preparation')->find($id);
            $delivery = Delivery::whereIn('status', ['preparation', 'approved'])->find($id);

            if(!$delivery) {
                return $this->showNotFound();
            }
            
            $vehicle = VehicleModel::where('id', $request->vehicle_id)->notUnderMaintenance()->first();
            if (!$vehicle) {
                return $this->fail('The selected vehicle is under maintenance.', 200);
            }
            
            if(count($request->selected_orders) < 1 && !isset($request->description)) return $this->fail('Input why no order is selected in the description.', 200);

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

            // if(!isset($direction_id)) return $this->fail('Cannot found direction for delivery.', 200);

            $delivery->update([
                'vehicle_id' => $request->vehicle_id,
                'driver_id' => $request->driver_id ?? null,
                'delivery_date' => checkValidDate($request->delivery_date) ? DateLib::convertDateFromString($request->delivery_date) : null,
                'expect_return_date' => checkValidDate($request->expect_return_date) ? DateLib::convertDateFromString($request->expect_return_date) : null,
                'description' => $request->description,
                'second_driver_id'=> $request->second_driver_id,
                'second_driver_mission_allowance' => $request->second_driver_mission_allowance,                
                'mission_allowance' => $request->mission_allowance,
                'additional_km' => $request->additional_km,
                'additional_mission_allowance' => $request->additional_mission_allowance,
                'trip_order' => $request->trip_order,
                'expect_complete_delivery_date' => checkValidDate($request->expect_complete_delivery_date) ? DateLib::convertDateFromString($request->expect_complete_delivery_date) : null,
                'seal_number' => $request->seal_number ?? '',
                'delivery_note' => $request->delivery_note ?? '',
                'custom_delivery_note' => $request->custom_delivery_note ?? '',
                // 'status' => config('delivery.status.preparation')
            ]);

            //Product tracking block
            if($delivery->product_trackings) {
                $delivery->product_trackings()->delete();
            }
            $product_inventory_trackings = [];
            //Calculate stock for fuel mission
            if($delivery->product_id != $request->product_id) {
                $product = Product::find($delivery->product_id);
                $mission_qty = $product->mission_qty - ($delivery->fuel_for_mission + $delivery->additional_fuel_for_mission);
                if($product) {
                    $product->update([
                        'mission_qty' => $mission_qty
                    ]);

                    $delivery->update([
                        'fuel_for_mission' => 0,
                        'additional_fuel_for_mission' => 0,
                        'fuel_for_in_city' => 0,
                        'fuel_for_pumping' => 0
                    ]);
                } 
            }

            if($request->product_id){
                $product = Product::find($request->product_id);

                //Stock calculation block
                // $available_qty = $product->qty - ($product->total_booked_qty + $product->reserved_qty);
                $available_qty = $product->qty - ($product->booked_qty + $product->reserved_qty);
                $total_fuel_for_mission = (int) $request->fuel_for_mission + (int) $request->additional_fuel_for_mission;
                if($total_fuel_for_mission > $available_qty) {

                    return $this->fail('Product is not enough stock (' . $product->name . ').');
                } 

                $total_added_fuel_for_mission = (int) $delivery->fuel_for_mission + (int) $delivery->additional_fuel_for_mission;
                $mission_qty = $product->mission_qty + ($total_fuel_for_mission - $total_added_fuel_for_mission);
                
                $product->update([
                    'mission_qty' => $mission_qty
                ]);

                $product_inventory_trackings[] = [
                    'product_id' => $request->product_id,
                    'qty' => -$total_fuel_for_mission,
                    'note' => 'From mission allowance of delivery id:' . $delivery->id,
                    'is_can_confirm' => 0,
                    'able_id' => $delivery->id,
                    'able_type' => Delivery::class
                ];

                ProductInventoryTracking::insert($product_inventory_trackings);
            }

            $delivery->update([
                'fuel_for_mission' => $request->fuel_for_mission ? $request->fuel_for_mission : 0,
                'additional_fuel_for_mission' => $request->additional_fuel_for_mission ? $request->additional_fuel_for_mission : 0,
                'fuel_for_in_city' => $request->fuel_for_in_city ? $request->fuel_for_in_city : 0,
                'fuel_for_pumping' => $request->fuel_for_pumping ? $request->fuel_for_pumping : 0,
                'product_id' => $request->product_id
            ]);
            if(isset($request->direction_id)) {
                $delivery->update(['direction_id' => $request->direction_id]);
            }

            DB::commit();
            return $this->ok();
        } catch (Exception $e) {
            DB::rollback();
            report($e);
            return $this->fail($e->getMessage(), 500);
        }
    }

    public function confirmDelivery($id)
    {
        try{
            DB::beginTransaction();
            $delivery = Delivery::whereIn('status', ['preparation', 'approved'])->find($id);

            if(!$delivery) {
                return $this->showNotFound();
            }

            if($delivery->status == 'preparation' && $delivery->compartments->count() != $delivery->vehicle->compartments->count()) {
                return $this->fail('Vehicle ' . $delivery->vehicle->license_plate . ' has ' . $delivery->vehicle->compartments->count() . ' compartments please fill all compartments or approve to delivery', 200);
            }

            $orders = Order::where('delivery_id', $delivery->id)->get();

            foreach ($orders as $order) {
                $order->update([
                    'amount' => Compartment::withTrashed()->find($order->compartment_id)->amount
                ]);
            }

            $delivery->trackings()->create([
                'user_id' => auth()->user()->id,
                'user_type' => User::class,
                'message' => 'delivery.confirmed'
            ]);

            if(!$delivery->driver->status || !$delivery->driver->is_approved || !$delivery->driver->is_active) {
                
                return back()->with('error', 'You cannot confirm this delivery because driver is inactive.');
            }

            $delivery->update([
                'status' => config('delivery.status.confirmed')
            ]);

            $user_ids = array($delivery->driver_id, $delivery->second_driver_id);
            if($user_ids) {
                $data = [
                    'title' => [
                        'kh' => config('notification.template.kh.confirm_delivery.title'),
                        'en' => config('notification.template.en.confirm_delivery.title')
                    ],
                    'message' => [
                        'kh' => replaceAttributes(config('notification.template.kh.confirm_delivery.content'), [
                            ':delivery_id' => 'ID #'.$delivery->id
                        ]),
                        'en' => replaceAttributes(config('notification.template.en.confirm_delivery.content'), [
                            ':delivery_id' => 'ID #'.$delivery->id
                        ])
                    ]
                ];

                NotificationLib::createAndSend('driver', $user_ids, $data, 'delivery', $delivery->id);
            }

            DB::commit();

            return redirect()->to('delivery')->with('success', 'Delivery has been confirmed successful.');
        }catch (Exception $exception){
            DB::rollback();
            report($exception);
            return $this->fail($exception->getMessage(), 500);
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

            $delivery->update([
                'status' => config('delivery.status.approved'),
                'approved_by' => auth()->user()->id
            ]);

            $delivery->trackings()->create([
                'user_id' => auth()->user()->id,
                'user_type' => User::class,
                'message' => 'delivery.approved'
            ]);

            DB::commit();
            return redirect()->to('delivery')->with('success', 'Delivery has been approved successful.');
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

            // $delivery = Delivery::where('status','preparation')->find($id);
            $delivery = Delivery::whereIn('status', ['preparation', 'approved'])->find($id);

            if(!$delivery) {
                return back()->with(['error' => __('fleet.can_not_cancel_resource_in_used', ['attribute' => 'delivery'])]);
            }
            
            foreach($delivery->orders as $order) {
                $booked_qty = $order->product['booked_qty'] - $order['amount'];
                $total_booked_qty = $order->product['total_booked_qty'] - $order['amount'] ;
                $order->product->update([
                    'booked_qty' => $booked_qty,
                    'total_booked_qty' => $total_booked_qty
                ]);
                $order->product_trackings()->delete();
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
            return redirect()->to('delivery')->with('success', 'Delivery has been cancelled.');
        } catch (Exception $exception) {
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

            // foreach ($product_inventory_trackings->get() as $product_inventory_tracking) {
            //     $product = $product_inventory_tracking->product;
            //     if($product) {
            //         $product->update([
            //             'qty' => $product->qty + $product_inventory_tracking->qty
            //         ]);
            //     }
            // }

            $product_inventory_trackings->update([
                'status' => config('delivery.status.confirmed')
            ]);

            $delivery->orders()->update([
                'status' => 'in_progress',
                'start_date' => now()
            ]);

            $delivery->update([
                'status' => config('delivery.status.start_delivery')
            ]);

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
