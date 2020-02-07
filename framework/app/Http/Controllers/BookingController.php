<?php
namespace App\Http\Controllers;
use App\Http\Resources\Driver\DriverListSuggestionAdminResource;
use App\Model\Booking;
use App\Model\CustomerLocation;
use DB;
use App\Model\Compartment;
use App\Model\BookingCompartment;

class BookingController extends Controller
{
    public function index(){
        $bookings=Booking::with('customer')->where('status','booked')->get();
        return view('booking.index',compact('bookings'));
    }
    public function create(){

        return view('booking.create');
    }
    public function store(){
//        request()->validate([
//            'customer_location_id' => 'required',
//            'customer_id' => 'required',
//            'driver_id' => 'required',
//            'expected_at'=>'required',
//            'product_and_compartment_ids'=>'required',
//        ]);
        $booking = Booking::create([
            'customer_location_id'=>request()->customer_location_id,
            'customer_id'=>request()->customer_id,
            'driver_id'=>request()->driver_id,
            'expected_at'=>request()->expected_at,
            'status'=> 'booked'
        ]);

        foreach (request()->product_and_compartment_ids as $product_and_compartment_id )
        {
            Compartment::where('id', $product_and_compartment_id['compartment_id'])->update(['is_booked' => 1]);
            BookingCompartment::create([
                'booking_id' => $booking->id,
                'compartment_id' => $product_and_compartment_id['compartment_id'],
                'product_id' => $product_and_compartment_id['product_id']
            ]);
        }
    }

    public function edit($id)
    {
        $booking = Booking::with('customer', 'compartments', 'driver.driver_vehicle.vehicle', 'customer_location','products')->find($id);
        dd($booking);
        return view('booking.edit',compact('booking'));
    }
    public function update(){
        try {
            DB::BeginTransaction();

             $booking=Booking::find(request()->booking_id);

            if(!$booking) {
                return redirect()->back()->withInput()->with(['error' => 'Customer not found']);
            }
            $booking->update(request()->only('customer_location_id', 'customer_id', 'driver_id','expected_at'));
            foreach (request()->product_and_compartment_ids as $product_and_compartment_id )
            {
                Compartment::updateOrCreate(['id'=>$product_and_compartment_id['compartment_id']],['is_booked'=>1]);
                BookingCompartment::updateOrCreate([
                    'booking_id'=>request()->booking_id,
                    'compartment_id' => $product_and_compartment_id['compartment_id']
                ],
                    [
                        'booking_id' => $booking->id,
                        'compartment_id' => $product_and_compartment_id['compartment_id'],
                        'product_id' => $product_and_compartment_id['product_id']
                    ]);
            }
            DB::commit();
            return redirect('/booking');

        } catch (Exception $e) {
            DB::rollback();
            return redirect()->back()->withInput()->with(['error' => $e->getMessage()]);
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
            if(!$drivers) {
                return $this->fail('Customer Location Not Found');
            }
            return $this->ok(DriverListSuggestionAdminResource::collection($drivers));
        } catch (Exception $e) {
            report($e);
            return $this->fail($e->getMessage(), 500);
        }
    }
}
