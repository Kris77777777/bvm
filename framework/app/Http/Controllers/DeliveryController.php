<?php
namespace App\Http\Controllers;

use App\Http\Requests\DeliveryStoreRequest;
use App\Model\Driver;
use App\Model\Order;
use App\Model\CanceledDelivery;
use App\Model\Compartment;
use App\Model\Direction;
use App\Model\Delivery;
use App\Model\ProductInventoryTracking;
use App\Model\Tracking;
use App\Model\TripIssue;
use App\Model\User;
use App\Model\VehicleModel;
use DB;
use Exception;
use App\Core\NotificationLib;
use App\Model\NotificationUser;

class DeliveryController extends Controller
{
    public function index()
    {
        $only_columns = ['deliveries.id','vehicles.license_plate','directions.name'];

        $order = in_array(request('order'), $only_columns) ? request('order') : 'deliveries.created_at';

        $data = Delivery::listAdmin([
            'search' =>request('search'),
            'order' => $order,
            'sort' => request('sort') ?? 'desc'
        ]);

        $vehicles = VehicleModel::withCount('compartments')
            ->with('driver.driver', 'compartments')
            ->when(!request('show_all_vehicles'), function ($q) {
                $q->whereHas('compartments', function ($q) {
                    $q->where('is_booked', '<>', 1);
                });
            })
            ->orderBy('compartments_count', 'desc')
            ->get();

        return view('delivery.index', compact('data', 'vehicles'));
    }

    public function create()
    {
        $directions = Direction::all(['id', 'name']);

        $drivers=Driver::get()->map(function ($driver){
                if( $driver->getMeta('is_active') == 1){
                    return (object) [
                        'id' => $driver->id,
                        'name' =>$driver->name
                    ];
                }
                return (object) [
                        'id' => '',
                        'name' => ''];

         });

        $vehicles = VehicleModel::with('compartments')
                            ->doesntHave('compartments.deliveries')
                            ->has('compartments')
                            ->get()
                            ->map(function ($vehicle) {
                                return $vehicle->only('id', 'license_plate') + [
                                    'compartments' => $vehicle->compartments->map(function ($compartment) {
                                        return $compartment->only('id', 'name', 'amount') + [
                                            'is_selected' => false
                                        ];
                                    })
                                ];
                            });

        $orders = Order::with('booking', 'compartment.vehicle', 'product', 'customer_location.direction', 'customer_location.customer')
                                                    ->whereHas('booking', function ($q) {
                                                        $q->where('status', 'confirmed');
                                                    })
                                                    ->whereNull('delivery_id')
                                                    ->get()
                                                    ->map(function ($order) {
                                                        return $order->only('booking_id', 'compartment_id', 'product_id') + [
                                                            'direction_id' => $order->customer_location->direction_id,
                                                            'direction' => $order->customer_location->direction->name ?? null,
                                                            'vehicle_id' => $order->compartment->vehicle->id ?? null,
                                                            'compartment_name' => $order->compartment->name ?? null,
                                                            'compartment_amount' => $order->compartment->amount ?? null,
                                                            'product_name' => $order->product->name ?? null,
                                                            'booking_date' => formatDateTime($order->booking->created_at ?? null),
                                                            'booking_expected_at' => formatDateTime($order->booking->expected_at ?? null),
                                                            'customer_name' => $order->customer_location->customer->name ?? null,
                                                            'status' => $order->status
                                                        ];
                                                    });

        $vehicles_availability = VehicleModel::withCount('compartments')
            ->with('driver.driver', 'compartments')
            ->when(!request('show_all_vehicles'), function ($q) {
                $q->whereHas('compartments', function ($q) {
                    $q->where('is_booked', '<>', 1);
                });
            })
            ->orderBy('compartments_count', 'desc')
            ->get();

        return view('delivery.create', compact('directions', 'orders', 'vehicles', 'vehicles_availability','drivers'));
    }

    public function store(DeliveryStoreRequest $request)
    {
        try {
            DB::BeginTransaction();

            $delivery = Delivery::create([
                'vehicle_id' => $request->vehicle_id,
                'delivery_date' =>  formatDateTimeBack($request->delivery_date),
                'expected_date' =>formatDateTimeBack($request->expected_date),
                'description' =>$request->description,
                'second_driver'=>$request->second_driver,
                'seal_number' => $request->seal_number,
                'warehouse_export_card' => $request->warehouse_export_card,
                'customs_card' => $request->customs_card,
                'expected_completed_delivery_date' => formatDateTimeBack($request->expected_completed_delivery_date)
            ]);

            foreach ($request->selected_orders as $order) {
                $order = Order::with('customer_location')->where('booking_id', $order['booking_id'])->where('compartment_id', $order['compartment_id'])->whereNull('delivery_id')->first();

                if(!$order) {
                    return $this->fail('Booking is already delivery.', 200);
                }

                $selected_compartment = Compartment::withTrashed()->select('amount')->find($order->compartment_id);

                if(!$selected_compartment) return $this->fail('Cannot find compartment match order amount.', 200);

                Compartment::where('id', $order->compartment_id)->update([
                    'is_booked' => 0
                ]);

                $compartment = Compartment::select('id')
                                        ->where('vehicle_id', $request->vehicle_id)
                                        ->whereDoesntHave('deliveries', function ($q) use ($delivery) {
                                            $q->where('deliveries.id', '<>', $delivery->id);
                                        })
                                        ->where('amount', $selected_compartment->amount)
                                        ->first();

                if(!$compartment) return $this->fail('Cannot find compartment match order amount.', 200);

                Order::where('booking_id', $order->booking_id)
                                    ->where('compartment_id', $order->compartment_id)
                                    ->update(['delivery_id' => $delivery->id, 'delivery_compartment_id' => $compartment->id]);

                Compartment::where('id', $compartment->id)->update([
                    'is_booked' => 1
                ]);

                $direction_id = $order->customer_location->direction_id;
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

                NotificationLib::createAndSend('user', $user_ids->toArray(), $data, 'delivery', $delivery->id);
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
        $data = Delivery::with('issues.trip_issue', 'issues.user', 'issues.trip_issue', 'feedbacks.user')->findOrFail($id, ['id', 'vehicle_id', 'direction_id', 'delivery_date', 'expected_date','status', 'description','seal_number', 'warehouse_export_card', 'customs_card', 'expected_completed_delivery_date','second_driver']);

        $directions = Direction::all(['id', 'name']);

        $trip_issues = TripIssue::all(['id', 'name', 'icon']);

        $drivers=Driver::get()->map(function ($driver){
            if( $driver->getMeta('is_active') == 1){
                return (object)[
                    'id' => $driver->id,
                    'name' =>$driver->name
                ];
            }
            return (object)[
                'id' => '',
                'name' => ''];

        });

        $vehicles = VehicleModel::with('compartments')
                                ->when($data->status == 'preparation', function ($q)  use ($id) {
                                    $q->where(function ($q) use ($id) {
                                        $q
                                            ->doesntHave('compartments.deliveries')
                                            ->orWhereHas('compartments.deliveries', function ($q) use ($id) {
                                                $q->where('deliveries.id', $id);
                                            });
                                    });
                                })
                                ->has('compartments')
                                ->get()
                                ->map(function ($vehicle) {
                                    return $vehicle->only('id', 'license_plate') + [
                                            'compartments' => $vehicle->compartments->map(function ($compartment) {
                                                return $compartment->only('id', 'name', 'amount') + [
                                                        'is_selected' => optional($compartment->deliveries)->count()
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
                                                                'direction_id' => $order->customer_location->direction_id,
                                                                'direction' => $order->customer_location->direction->name ?? null,
                                                                'vehicle_id' => $order->compartment->vehicle->id ?? null,
                                                                'compartment_name' => $order->compartment->name ?? null,
                                                                'compartment_amount' => $order->compartment->amount ?? null,
                                                                'product_name' => $order->product->name ?? null,
                                                                'booking_date' => formatDateTime($order->booking->created_at ?? null),
                                                                'booking_expected_at' => formatDateTime($order->booking->expected_at ?? null),
                                                                'customer_name' => $order->customer_location->customer->name ?? null,
                                                                'status' => $order->status
                                                            ];
                                                    });

        if($data->status == 'canceled') {
            $query = CanceledDelivery::query();
        } else {
            $query = Order::query();
        }

        $selected_orders = $query->with('booking', 'compartment.vehicle', 'product', 'customer_location.direction', 'customer_location.customer', 'trackings', 'issues.user', 'issues.trip_issue', 'feedbacks.user')
                                                ->where('delivery_id', $id)
                                                ->get()
                                                ->map(function ($order)  use ($data) {
                                                    $compartment_amount = in_array($data->status, ['preparation']) ? $order->compartment->amount : $order->amount;

                                                    return $order->only('booking_id', 'compartment_id', 'product_id') + [
                                                            'id' => $order->id ?? null,
                                                            'direction_id' => $order->customer_location->direction_id,
                                                            'direction' => $order->customer_location->direction->name ?? null,
                                                            'vehicle_id' => $order->compartment->vehicle->id ?? null,
                                                            'compartment_name' => $order->compartment->name ?? null,
                                                            'compartment_amount' => $compartment_amount,
                                                            'product_name' => $order->product->name ?? null,
                                                            'booking_date' => formatDateTime($order->booking->created_at ?? null),
                                                            'booking_expected_at' => formatDateTime($order->booking->expected_at ?? null),
                                                            'customer_name' => $order->customer_location->customer->name ?? null,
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
                                                            }),
                                                            'feedbacks' => $order->feedbacks->map(function($item) {
                                                                return $item->only('feedback') + [
                                                                        'created_at' => $item->created_at->format('Y-m-d h:i:s'),
                                                                        'user' => optional($item->user)->only('name'),
                                                                    ];
                                                            })
                                                        ];
                                                });

        $vehicles_availability = VehicleModel::withCount('compartments')
            ->with('driver.driver', 'compartments')
            ->when(!request('show_all_vehicles'), function ($q) {
                $q->whereHas('compartments', function ($q) {
                    $q->where('is_booked', '<>', 1);
                });
            })
            ->orderBy('compartments_count', 'desc')
            ->get();

        $trackings = Tracking::with('user')
                            ->where('trackingable_id', $data->id)
                            ->where('trackingable_type', Delivery::class)
                            ->get();

        NotificationUser::read('delivery', $data->id);

        return view('delivery.edit', compact('data', 'directions', 'orders', 'vehicles', 'selected_orders', 'trip_issues', 'vehicles_availability', 'trackings', 'trip_issues','drivers'));
    }

    public function update($id, DeliveryStoreRequest $request)
    {
        try {
            DB::BeginTransaction();

            $delivery = Delivery::where('status', 'preparation')->find($id);

            if(!$delivery) return $this->fail('Delivery not found');

            Order::where('delivery_id', $id)->update(['delivery_id' => null]);
            foreach ($request->selected_orders as $order) {
                $order = Order::with('customer_location')
                                                        ->where('booking_id', $order['booking_id'])
                                                        ->where('compartment_id', $order['compartment_id'])
                                                        ->where(function ($q) use ($id) {
                                                            $q
                                                                ->whereNull('delivery_id')
                                                                ->orWhere('delivery_id', $id);
                                                        })
                                                        ->first();

                if(!$order) {
                    return $this->fail('Booking is already delivery.', 200);
                }

                $selected_compartment = Compartment::withTrashed()->select('amount')->find($order->compartment_id);

                if(!$selected_compartment) return $this->fail('Cannot find compartment match order amount.', 200);

                Compartment::where('id', $order->compartment_id)->update([
                    'is_booked' => 0
                ]);

                $compartment = Compartment::select('id')
                                            ->where('vehicle_id', $request->vehicle_id)
                                            ->whereDoesntHave('deliveries', function ($q) use ($id) {
                                                $q->where('deliveries.id', '<>', $id);
                                            })
                                            ->where('amount', $selected_compartment->amount)
                                            ->first();

                if(!$compartment) return $this->fail('Cannot find compartment match order amount.', 200);

                Order::where('booking_id', $order->booking_id)
                    ->where('compartment_id', $order->compartment_id)
                    ->update(['delivery_id' => $id, 'delivery_compartment_id' => $compartment->id]);

                Compartment::where('id', $compartment->id)->update([
                    'is_booked' => 1
                ]);

                $direction_id = $order->customer_location->direction_id;
            }

            if(!isset($direction_id)) return $this->fail('Cannot found direction for delivery.', 200);

            $delivery->update([
                'vehicle_id' => $request->vehicle_id,
                'delivery_date' => formatDateTimeBack($request->delivery_date),
                'expected_date' => formatDateTimeBack($request->expected_date),
                'description' => $request->description,
                'direction_id' => $direction_id,
                'second_driver'=>$request->second_driver,
                'seal_number' => $request->seal_number,
                'warehouse_export_card' => $request->warehouse_export_card,
                'customs_card' => $request->customs_card,
                'expected_completed_delivery_date' => formatDateTimeBack($request->expected_completed_delivery_date)
            ]);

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
            DB::BeginTransaction();
            $delivery = Delivery::where('status', 'preparation')->find($id);

            if(!$delivery) {
                return $this->fail('Can not confirm delivery', 200);
            }

            $orders = Order::where('delivery_id', $delivery->id)->get();

            foreach ($orders as $order) {
                $order->update([
                    'amount' => Compartment::withTrashed()->find($order->compartment_id)->amount
                ]);
            }

            $delivery->update(['status' => 'confirmed']);

            $delivery->trackings()->create([
                'user_id' => auth()->user()->id,
                'user_type' => User::class,
                'message' => 'delivery.confirmed'
            ]);

            DB::commit();
            return $this->ok();
        }catch (Exception $exception){
            DB::rollback();
            report($exception);
            return $this->fail('Can not confirm delivery');
        }
    }

    public function approveDelivery($id)
    {
        try{
            DB::BeginTransaction();
            $delivery = Delivery::where('status', 'confirmed')->find($id);

            if(!$delivery) {
                return back()->with('error', 'Can not approve delivery');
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
            return back()->with('error', 'Can not approve delivery');
        }
    }

    public function cancelDelivery($id)
    {
        try {
            DB::BeginTransaction();

            $delivery = Delivery::where('status','preparation')->find($id);

            if(!$delivery) return $this->fail('Can not cancel delivery', 200);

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
            return $this->fail('Can not cancel delivery');
        }
    }

    public function startDelivery($id)
    {
        try {
            DB::BeginTransaction();

            $delivery = Delivery::with('compartments', 'vehicle.compartments', 'bookings')->whereIn('status', ['confirmed', 'approved'])->find($id);

            if(!$delivery) {
                session()->put('error', 'Delivery not found.');
                return redirect()->to('delivery');
            }

            if($delivery->status == 'confirmed' && $delivery->compartments->count() != $delivery->vehicle->compartments->count()) {
                session()->put('error', 'Truck ' . $delivery->vehicle->license_plate . ' has ' . $delivery->vehicle->compartments->count() . ' compartments please fill all compartments or approve to delivery');
                return redirect()->to('delivery');
            }

            $product_inventory_trackings = ProductInventoryTracking::whereIn('able_id', $delivery->bookings->pluck('pivot.id'))
                                    ->where('able_type', Order::class)->where('status', 'pending')->get();

            foreach ($product_inventory_trackings as $product_inventory_tracking) {
                $product = $product_inventory_tracking->product;

                if($product) {
                    $product->update([
                        'qty' => $product->qty + $product_inventory_tracking->qty
                    ]);
                }
            }

            ProductInventoryTracking::whereIn('able_id', $delivery->bookings->pluck('pivot.id'))
                ->where('able_type', Order::class)->where('status', 'pending')->update(['status' => 'confirmed']);

            Order::whereIn('id', $delivery->bookings->pluck('pivot.id'))->update(['status' => 'in_progress','start_date'=>now()]);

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
            session()->put('error', 'Can not start delivery');
            return redirect()->to('delivery');
        }
    }

    public function arrivedInParking($id)
    {
        try{
            DB::BeginTransaction();
            $delivery = Delivery::where('status', 'return')->find($id);

            if(!$delivery) {
                return back()->with('error', 'Can not approve delivery');
            }

            $delivery->update(['status' => 'arrived_in_parking']);

            $delivery->trackings()->create([
                'user_id' => auth()->user()->id,
                'user_type' => User::class,
                'message' => 'delivery.arrived_in_parking'
            ]);

            $delivery->compartments()->update(['is_booked' => 0]);

            DB::commit();
            return redirect()->to('delivery');
        }catch (Exception $exception){
            DB::rollback();
            report($exception);
            return back()->with('error', 'Can not approve delivery');
        }
    }
}
