<?php
namespace App\Http\Controllers;

use DB;
use Exception;
use Carbon\Carbon;
use App\Model\User;
use App\Model\Order;
use App\Core\DateLib;
use App\Model\Booking;
use App\Model\Product;
use App\Model\Station;
use App\Model\Customer;
use App\Model\Tracking;
use App\Model\TripIssue;
use App\Model\Compartment;
use App\Model\VehicleModel;
use Illuminate\Http\Request;
use App\Core\NotificationLib;
use App\Model\NotificationUser;
use App\Model\ProductInventoryTracking;
use App\Http\Resources\Station\ListAllStationResource;
use App\Http\Resources\Driver\DriverListSuggestionAdminResource;
use App\Http\Resources\Driver\DriverListSuggestionByBookingAdminResource;

class BookingController extends Controller
{
    public function index()
    {
        $only_columns = ['bookings.id','customers.name'];
        $from_date = request('from_date') ?? '';
        $to_date = request('to_date') ?? '';

        $order = in_array(request('order'), $only_columns) ? request('order') : 'bookings.created_at';

        $data = Booking::select('bookings.*', 'bookings.id as id')
                            ->join('customers', 'customers.id', 'bookings.customer_id', 'vehicle')
                            ->when(filled(request('name')), function ($q) {
                                $q->whereHas('customer', function ($query) {
                                    $query->where('name','LIKE', '%' . request()->get('name') . '%');
                                });
                            })
                            ->when(filled($to_date), function($q) use ($from_date, $to_date){
                                 $q->whereBetween('booking_date', [$from_date." 00:00:00", $to_date." 23:59:59"]);
                             })
                            ->with('vehicle')
                            ->orderBy($order, request('sort') ?? 'desc')
                            ->paginate(request('limit') ?? 15)
                        ->appends([
                            'name' => request('name'),
                            'from_date' => $from_date,
                            'to_date' => $to_date,
                            'sort' => request('sort'),
                            'order' => request('order'),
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

        $products = Product::getProductInventory();
        $query_string = request()->input();

        return view('bookings.index',compact(
                'data', 
                'vehicles', 
                'products',
                'query_string'
            ));
    }

    public function create()
    {
        $products = Product::getProductInventory();
        $vehicles = VehicleModel::withCount(['compartments' =>  function($q) {
                $q->approved();
            }])
            ->whereHas('compartments', function($q) {
                $q->approved();
            })
            ->approved()
            ->whereHas('driver')
            ->with('maintenance')
            ->notUnderMaintenance()
            ->with('driver')
            ->orderBy('compartments_count', 'desc')
            ->get()
            ->map(function($vehicle) {
                return (object) [
                    'id' => $vehicle->id,
                    'model' => $vehicle->model,
                    'plate_number' => $vehicle->plate_number,
                    'vehicle_with_amount' => $vehicle->plate_number.' '.'('.$vehicle->compartments->sum('amount').')',
                    'amount' => $vehicle->compartments->sum('amount'),
                    'driver' => $vehicle->driver,
                    'compartments' => $vehicle->compartments
                ];
            });

        $stations = ListAllStationResource::collection(Station::get());
        $customers = Customer::approved()->get();

        $compartments = Compartment::has('vehicle')
                                    ->approved()
                                    ->get()
                                    ->map(function ($compartment) {
                                        return [
                                            'id' => $compartment->id,
                                            'name' => $compartment->name,
                                            'amount' => $compartment->amount,
                                            'vehicle_id' => $compartment->vehicle->id,
                                            'is_booked' => $compartment->is_booked,
                                            'license_plate' => $compartment->vehicle->plate_number,
                                            'name_with_amount' => $compartment->name.'-'.$compartment->amount
                                        ];
                                    });
        $product_compartments = Order::select(
                                'status', 
                                'booking_id', 
                                'product_id', 
                                'compartment_id', 
                                'finish_date as completed_date',
                                'customer_location_id as location_id')->get();

        return view('bookings.create', compact(
                'products', 
                'customers', 
                'compartments', 
                'product_compartments',
                'stations',
                'vehicles'));
    }

    public function store(Request $request)
    {
        try {
            DB::BeginTransaction();

            if($request->status && !count($request->product_compartments ?? [])) return $this->fail('Please add at least one order to confirm booking', 200);

            $vehicle = VehicleModel::where('id', $request->vehicle_id)->notUnderMaintenance()->first();
            if (!$vehicle) {
                return $this->fail('The selected vehicle is under maintenance.', 200);
            }

            $booking = Booking::create([
                'customer_id'=>$request->customer_id,
                'expect_delivery_date' => DateLib::convertDateFromString($request->expected_at),
                'booking_date' => DateLib::convertDateFromString($request->booking_date),
                'phone_number' => $request->phone_number,
                'vehicle_id' => $request->vehicle_id,
                'note' => $request->note,
                'status'=> 'pending',
            ]);

            $orders = [];

            foreach ($request->product_compartments as $product_compartment )
            {
                $compartment = Compartment::has('vehicle')
                                            ->where('id', $product_compartment['compartment_id'])
                                            ->get();

                if(!count($compartment)) {
                    if($compartment->vehicle) return $this->fail('Compartment: ' . $compartment->vehicle->license_plate . ' - ' . $compartment->name . ' or more has been booked');

                    return $this->fail('Compartment has been booked');
                }

                $compartment = Compartment::with('vehicle.compartments.pending_bookings')->has('vehicle')->find($product_compartment['compartment_id']);

                if(!$compartment) {
                    if($compartment->vehicle) return $this->fail('Compartment: ' . $compartment->vehicle->license_plate . ' - ' . $compartment->name . ' or more has been booked');

                    return $this->fail('Compartment has been booked');
                }

                $orders[$product_compartment['compartment_id']] = [
                    'product_id' => $product_compartment['product_id'],
                    'customer_location_id' => $product_compartment['location_id'],
                    'direction_id' => $product_compartment['main_direction_id'],
                    'amount' => $compartment->amount
                ];
            }

            $booking->compartments()->sync($orders);

            $booking->trackings()->create([
                'user_id' => auth()->user()->id,
                'user_type' => User::class,
                'message' => 'bookings.created',
            ]);

            if($request->status) {
                $booking->trackings()->create([
                    'user_id' => auth()->user()->id,
                    'user_type' => User::class,
                    'message' => 'bookings.confirmed',
                ]);

                $products = [];
                $product_inventory_trackings =[];
                foreach ($booking->fresh('compartments')->compartments as $compartment) {
                    $products[$compartment->pivot->product_id] = ($products[$compartment->pivot->product_id] ?? 0) + $compartment->amount;

                    $product_inventory_trackings[] = [
                        'product_id' => $compartment->pivot->product_id,
                        'qty' => -$compartment->amount,
                        'note' => 'From Booking ID:' . $booking->id . ' - Compartment : ' . $compartment->name,
                        'is_can_confirm' => 0,
                        'able_id' => $compartment->pivot->id,
                        'able_type' => Order::class
                    ];
                }

                if($booking->status != 'approved') {
                    $product_names = [];
                    foreach ($products as $key => $amount) {
                        $product = Product::with(['inventory_trackings' => function ($q) {
                            $q->where('status', 'pending');
                        }])->find($key);

                        // $available_qty = $product->qty - ($product->total_booked_qty + $product->reserved_qty + $product->mission_qty);
                        $available_qty = $product->qty - ($product->booked_qty + $product->reserved_qty);

                        if($amount > $available_qty) {
                            $product_names[] = $product->name;
                        } else {
                            $product->update([
                                'booked_qty' => $amount + $product->booked_qty,
                                'total_booked_qty' => $amount + $product->booked_qty,
                            ]);
                        }
                    }
                    if (count($product_names)) return $this->fail('Product do not has enough stock (' . implode(' and ', $product_names) . ').', 200);
                }

                ProductInventoryTracking::insert($product_inventory_trackings);
            }

            $user_ids = User::getIdsWhereHasPermission('notification', 'booking');
            if($user_ids->isNotEmpty()) {
                $data = [
                    'title' => [
                        'en' => config('notification.template.en.new_booking.title')
                    ],
                    'message' => [
                        'en' => replaceAttributes(config('notification.template.en.new_booking.content'), [
                            ':user_name' => auth()->user()->name
                        ])
                    ]
                ];

                NotificationLib::createAndSend('user', $user_ids->toArray(), $data, 'booking', $booking->id);
            }

            DB::commit();
            return $this->ok();
        }catch (Exception $e) {
            DB::rollback();
            report($e);
            return $this->fail($e->getMessage(), 500);
        }
    }

    public function edit($id)
    {
        $booking = Booking::with(
                'issues.trip_issue', 
                'issues.user', 
                'issues.trip_issue', 
                'feedbacks.user')
                ->findOrFail($id);

        $trip_issues = TripIssue::all(['id', 'name', 'icon']);

        $customers = Customer::approved()->get();
        $products = Product::getProductInventory();
        $vehicles = VehicleModel::withCount(['compartments' =>  function($q) {
                        $q->approved();
                    }])
                    ->whereHas('compartments', function($q) {
                        $q->approved();
                    })
                    ->approved()
                    ->whereHas('driver')
                    ->notUnderMaintenance($booking->vehicle_id)
                    ->with('driver', 'compartments')
                    ->orderBy('compartments_count', 'desc')
                    ->get()
                    ->map(function($vehicle) {
                        return (object) [
                            'id' => $vehicle->id,
                            'model' => $vehicle->model,
                            'vehicle_with_amount' => $vehicle->plate_number.' '.'('.$vehicle->compartments->sum('amount').')',
                            'plate_number' => $vehicle->plate_number,
                            'amount' => $vehicle->compartments->sum('amount'),
                            'driver' => $vehicle->driver,
                            'compartments' => $vehicle->compartments
                        ];
                    });

        $stations = ListAllStationResource::collection(Station::get());

        $compartments = Compartment::withTrashed()->with('vehicle.compartments.pending_bookings')
                                    ->has('vehicle')
                                    ->approved()
                                    ->where(function ($q) use ($id) {
                                        $q->whereNull('deleted_at')
                                            ->orWhereHas('bookings', function ($q) use ($id){
                                                $q->where('bookings.id', $id);
                                            });
                                    })
                                    ->get()
                                    ->map(function ($compartment) {
                                        return [
                                            'id' => $compartment->id,
                                            'name' => $compartment->name,
                                            'amount' => $compartment->amount,
                                            'vehicle_id' => $compartment->vehicle->id,
                                            'license_plate' => $compartment->vehicle->plate_number,
                                            'name_with_amount' => $compartment->name.'-'.$compartment->amount
                                        ];
                                    });

        $product_compartments = Order::select(
                                'amount',
                                'status', 
                                'booking_id', 
                                'product_id', 
                                'compartment_id', 
                                'direction_id as main_direction_id',
                                'customer_location_id as location_id')
                        ->where('booking_id', $booking->id)->get();

        $trackings = Tracking::with('user')
            ->where('trackingable_id', $booking->id)
            ->where('trackingable_type', Booking::class)
            ->get();

        NotificationUser::read('booking', $booking->id);

        return view('bookings.edit',compact(
            'booking', 
            'products', 
            'compartments', 
            'product_compartments', 
            'vehicles', 
            'trackings', 
            'stations',
            'customers',
            'trip_issues'));
    }

    public function update(Request $request, $id)
    {
        try {
            DB::BeginTransaction();

            $booking = Booking::find($id);

            if($request->status && !count($request->product_compartments ?? [])) {
                return $this->fail('Please add at least one order to confirm booking', 200);
            }
            
            $vehicle = VehicleModel::where('id', $request->vehicle_id)->notUnderMaintenance()->first();
            if (!$vehicle) {
                return $this->fail('The selected vehicle is under maintenance.', 200);
            }

            $booking->update([
                'customer_id'=>$request->customer_id,
                'expect_delivery_date' => DateLib::convertDateFromString($request->expected_at),
                'booking_date' => DateLib::convertDateFromString($request->booking_date),
                'phone_number' => $request->phone_number,
                'vehicle_id' => $request->vehicle_id,
                'note' => $request->note,
                'status'=> 'pending',
            ]);

            $orders = [];

            $current_compartments = [];
            foreach ($request->product_compartments as $product_compartment )
            {
                $compartment = Compartment::has('vehicle')
                                            ->where('id', $product_compartment['compartment_id'])
                                            ->get();

                if(!count($compartment)) {
                    if($compartment->vehicle) return $this->fail('Compartment: ' . $compartment->vehicle->license_plate . ' - ' . $compartment->name . ' or more has been booked');

                    return $this->fail('Compartment has been booked');
                }

                Compartment::has('vehicle')
                            ->where('id', $product_compartment['compartment_id'])
                            ->update(['is_booked' => 1]);

                $compartment = Compartment::withTrashed()->with('vehicle.compartments.pending_bookings')->has('vehicle')->find($product_compartment['compartment_id']);

                if(!$compartment) {
                    if($compartment->vehicle) return $this->fail('Compartment: ' . $compartment->vehicle->license_plate . ' - ' . $compartment->name . ' or more has been booked');

                    return $this->fail('Compartment has been booked');
                }

                $orders[$product_compartment['compartment_id']] = [
                    'product_id' => $product_compartment['product_id'],
                    'customer_location_id' => $product_compartment['location_id'],
                    'direction_id' => $product_compartment['main_direction_id'],
                    'amount' => $compartment->amount
                ];
                $current_compartments[] = $product_compartment['compartment_id'];
            }
            
            foreach($booking->orders as $order) {
                if (!in_array($order->compartment_id, $current_compartments)) {
                    $booked_qty = $order->product['booked_qty'] - $order['amount'];
                    $total_booked_qty = $order->product['total_booked_qty'] - $order['amount'] ;
                    $order->product->update([
                        'booked_qty' => $booked_qty,
                        'total_booked_qty' => $total_booked_qty
                    ]);
    
                    $order->product_trackings()->delete();
                }
            }
            
            $booking->compartments()->sync($orders);

            if($request->status) {
                $booking->trackings()->create([
                    'user_id' => auth()->user()->id,
                    'user_type' => User::class,
                    'message' => 'bookings.approved',
                ]);

                $products = [];
                $product_inventory_trackings =[];
                foreach ($booking->fresh('compartments')->compartments as $compartment) {
                    $products[$compartment->pivot->product_id] = ($products[$compartment->pivot->product_id] ?? 0) + $compartment->amount;

                    $product_inventory_trackings[] = [
                        'product_id' => $compartment->pivot->product_id,
                        'qty' => -$compartment->amount,
                        'note' => 'From Booking ID:' . $booking->id . ' - Compartment : ' . $compartment->name,
                        'is_can_confirm' => 0,
                        'able_id' => $compartment->pivot->id,
                        'able_type' => Order::class
                    ];
                }

                if($booking->status != 'approved') {
                    $product_names = [];
                    foreach ($products as $key => $amount) {
                        $product = Product::with(['inventory_trackings' => function ($q) {
                            $q->where('status', 'pending');
                        }])->find($key);

                        // $available_qty = ($product->qty - ($product->total_booked_qty + $product->reserved_qty) + $product->mission_qty) + $product->booked_qty;
                        $available_qty = $product->qty - ($product->booked_qty + $product->reserved_qty);
                        $total_booked_qty = ($amount - $product->booked_qty) + $product->booked_qty;

                        if($amount > $available_qty) {
                            $product_names[] = $product->name;
                        } else {
                            $product->update([
                                'booked_qty' => $amount,
                                'total_booked_qty' => $total_booked_qty,
                            ]);
                        }
                    }

                    if (count($product_names)) return $this->fail('Product do not has enough stock (' . implode(' and ', $product_names) . ').', 200);
                }

                ProductInventoryTracking::insert($product_inventory_trackings);
            }

            $booking->trackings()->create([
                'user_id' => auth()->user()->id,
                'user_type' => User::class,
                'message' => 'bookings.updated',
            ]);

            DB::commit();
            return $this->ok();
        }catch (Exception $e) {
            DB::rollback();
            report($e);
            return $this->fail($e->getMessage(), 500);
        }
    }

    public function detail($id)
    {
        try{
            $booking = Booking::with('customer', 'compartments', 'driver.driver_vehicle.vehicle', 'customer_location','products')->find($id);

            if(!$booking)
            {
                return $this->fail('Booking not found', 200);
            }

            return $this->ok($booking);
        }catch (Exception $exception){
            report($exception);
            return $this->fail($exception->getMessage(), 500);
        }
    }
    public function printBooking(){
        return view('bookings.create_booking_for_print');
    }

    public function print($id){
        return view('bookings.print_booking');
    }

    public function destroy($id)
    {
        try {
            DB::beginTransaction();
            $booking = Booking::find($id);

            if(!$booking) {
                return $this->showNotFound();
            }

            foreach($booking->orders as $order) {
                $booked_qty = $order->product['booked_qty'] - $order['amount'];
                $total_booked_qty = $order->product['total_booked_qty'] - $order['amount'] ;
                $order->product->update([
                    'booked_qty' => $booked_qty,
                    'total_booked_qty' => $total_booked_qty
                ]);
            }

            $booking->compartments()->update([
                'is_booked' => true
            ]);

            $product_inventory_trackings = [];
            foreach ($booking->fresh('compartments')->compartments as $compartment) {
                $products[$compartment->pivot->product_id] = ($products[$compartment->pivot->product_id] ?? 0) + $compartment->amount;

                $product_inventory_trackings[] = [
                    'product_id' => $compartment->pivot->product_id,
                    'qty' => $compartment->amount,
                    'note' => 'From Booking ID:' . $booking->id . ' - Compartment : ' . $compartment->name,
                    'is_can_confirm' => 0,
                    'able_id' => $compartment->pivot->id,
                    'able_type' => Order::class
                ];
            }
            
            ProductInventoryTracking::insert($product_inventory_trackings);

            $booking->delete();
            DB::commit();

            return redirect('booking');

        } catch (Exception $exception){
            report($exception);
        }
    }

    public function listSuggestionDriver()
    {
        try {
            $params = [
                'customer_location_id' => request('customer_location_id'),
                'customer_id' => request('customer_id')
            ];

            $drivers = Booking::listSuggestionDriver($params);

            if(!$drivers)
            {
                return $this->fail('Customer Location Not Found', 200);
            }

            return $this->ok(DriverListSuggestionAdminResource::collection($drivers));
        } catch (Exception $e) {
            report($e);
            return $this->fail($e->getMessage(), 500);
        }
    }

    public function confirmBooking($id)
    {
        try{
            DB::BeginTransaction();
            $booking = Booking::with('compartments')
                                ->whereIn('status', ['pending', 'approved'])
                                ->find($id);

            if(!$booking) {
                return $this->fail('Can not confirm booking', 200);
            }

            $products = [];
            $product_inventory_trackings =[];
            foreach ($booking->compartments as $compartment) {
                $products[$compartment->pivot->product_id] = ($products[$compartment->pivot->product_id] ?? 0) + $compartment->amount;

                $product_inventory_trackings[] = [
                    'product_id' => $compartment->pivot->product_id,
                    'qty' => -$compartment->amount,
                    'note' => 'From Booking ID:' . $booking->id . ' - Compartment : ' . $compartment->name,
                    'is_can_confirm' => 0,
                    'able_id' => $compartment->pivot->id,
                    'able_type' => Order::class
                ];
            }

            if($booking->status != 'approved') {
                $product_names = [];
                foreach ($products as $key => $amount) {
                    $product = Product::with(['inventory_trackings' => function ($q) {
                        $q->where('status', 'pending');
                    }])->find($key);


                    if ($product->qty + $product->inventory_trackings->sum('qty') - $product->reserve_qty - $amount < 0) $product_names[] = $product->name;
                }

                if (count($product_names)) return $this->fail('Product do not has enough stock (' . implode(' and ', $product_names) . ').', 200);
            }

            ProductInventoryTracking::insert($product_inventory_trackings);

            $booking->update(['status'=>'confirmed']);

            $booking->trackings()->create([
                'user_id' => auth()->user()->id,
                'user_type' => User::class,
                'message' => 'bookings.confirmed',
            ]);

            DB::commit();
            return $this->ok();
        }catch (Exception $exception){
            DB::rollback();
            report($exception);
            return $this->fail('Can not confirm booking', 500);
        }
    }

    public function cancelBooking($id)
    {
        try{
            DB::BeginTransaction();
            $booking = Booking::whereIn('status',['pending', 'approved'])->find($id);

            if(!$booking) {
                return $this->showNotFound();
            }

            foreach($booking->orders as $order) {
                $booked_qty = $order->product['booked_qty'] - $order['amount'];
                $total_booked_qty = $order->product['total_booked_qty'] - $order['amount'] ;
                $order->product->update([
                    'booked_qty' => $booked_qty,
                    'total_booked_qty' => $total_booked_qty
                ]);
                $order->product_trackings()->delete();
            }

            $booking->update([
                'status' => 'cancelled',
                'cancelled_date' => Carbon::now()
                ]);

            $booking->compartments()->update(['is_booked' => 0]);

            $booking->trackings()->create([
                'user_id' => auth()->user()->id,
                'user_type' => User::class,
                'message' => 'bookings.cancelled',
            ]);

            DB::commit();

            return redirect('/booking')->with('success', 'This Booking has been cancelled.');
        }catch (Exception $exception)
        {
            DB::rollback();
            report($exception);
            return redirect('/booking')->with('error', $exception->getMessage());
        }
    }

    public function approveBooking($id)
    {
        try{
            DB::BeginTransaction();
            $booking = Booking::whereStatus('pending')->find($id);

            if(!$booking) {
                return $this->showNotFound();
            }

            $booking->update([
                'status' => 'approved',
                'approved_by' => auth()->user()->id
                ]);

            $booking->trackings()->create([
                'user_id' => auth()->user()->id,
                'user_type' => User::class,
                'message' => 'bookings.approved',
            ]);

            $booking->compartments()->update([
                'is_booked' => true
            ]);

            $user_ids = User::getIdsWhereHasPermission('notification', 'booking');
            if($user_ids->isNotEmpty()) {
                $data = [
                    'title' => [
                        'en' => config('notification.template.en.approve_booking.title')
                    ],
                    'message' => [
                        'en' => replaceAttributes(config('notification.template.en.approve_booking.content'), [
                            ':user_name' => auth()->user()->name,
                            ':booking_id' => $booking->id
                        ])
                    ]
                ];

                NotificationLib::createAndSend('user', $user_ids->toArray(), $data, 'booking', $booking->id);
            }

            DB::commit();

            return redirect('/booking')->with('success', 'This Booking has Approved!');
        }catch (Exception $exception)
        {
            DB::rollback();
            report($exception);
            return redirect('/booking')->with('error', $exception->getMessage());
        }
    }

    public function listSuggestionDriverByBooking()
    {
        try {
            $params = [
                'customer_location_id' => request('customer_location_id'),
                'customer_id' => request('customer_id'),
                'booking_id' => request('booking_id')
            ];

            $drivers = Booking::listSuggestionDriverByBooking($params);

            if(!$drivers)
            {
                return $this->fail('Customer Location Not Found', 200);
            }

            return $this->ok(DriverListSuggestionByBookingAdminResource::collection($drivers));
        } catch (Exception $e) {
            report($e);
            return $this->fail($e->getMessage(), 500);
        }
    }
}
