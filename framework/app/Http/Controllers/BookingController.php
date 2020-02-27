<?php
namespace App\Http\Controllers;
use App\Http\Resources\Driver\DriverListSuggestionAdminResource;
use App\Http\Resources\Driver\DriverListSuggestionByBookingAdminResource;
use App\Model\Booking;
use App\Model\Product;
use DB;
use App\Model\Compartment;
use League\Flysystem\Exception;

class BookingController extends Controller
{
    public function index(){
        $bookings=Booking::with('customer')->orderBy('created_at', 'desc')->get();
        return view('booking.index',compact('bookings'));
    }
    public function create(){
        $products = Product::all();

        return view('booking.create', compact('products'));
    }

    public function store()
    {
        $booking = Booking::create([
            'customer_location_id'=>request()->customer_location_id,
            'customer_id'=>request()->customer_id,
            'driver_id'=>request()->driver_id,
            'expected_at'=>request()->expected_at,
            'status'=> 'confirm',
            'check_status'=>'confirm'
        ]);

        $booking_compartments = [];
        foreach (request()->product_and_compartment_ids as $product_and_compartment_id )
        {
            Compartment::where('id', $product_and_compartment_id['compartment_id'])->update(['is_booked' => 1]);

            $booking_compartments[$product_and_compartment_id['compartment_id']] = [
                'product_id' => $product_and_compartment_id['product_id']
            ];
        }

        $booking->compartments()->sync($booking_compartments);

        return $this->ok();
    }

    public function edit($id)
    {
        $booking = Booking::with('customer', 'compartments', 'driver.driver_vehicle.vehicle', 'customer_location','products')->find($id);
        $products = Product::all();
        return view('booking.edit',compact('booking', 'products'));
    }

    public function update($id)
    {
        try {
            DB::BeginTransaction();

             $booking=Booking::with('compartments')->find($id);

            if(!$booking) {
                return $this->fail('Booking not found', 200);
            }
            $booking->update(request()->only('customer_location_id', 'driver_id','expected_at','status'));
            $booking->compartments()->update([
                'is_booked' => 0
            ]);

            $booking_compartments = [];
            foreach (request()->product_and_compartment_ids as $product_and_compartment_id )
            {
                Compartment::where('id', $product_and_compartment_id['compartment_id'])->update(['is_booked' => 1]);

                $booking_compartments[$product_and_compartment_id['compartment_id']] = [
                    'product_id' => $product_and_compartment_id['product_id']
                ];
            }

            $booking->compartments()->sync($booking_compartments);

            DB::commit();
            return $this->ok();
        } catch (Exception $e) {
            DB::rollback();
            return $this->fail( $e->getMessage(), 200);
        }
    }
    public function detail($id){
        try{
            $booking = Booking::with('customer', 'compartments', 'driver.driver_vehicle.vehicle', 'customer_location','products','quick_booking_products')->find($id);
            if(!$booking) {
                return $this->fail('Booking not found', 200);
            }
            return $this->ok($booking);
        }catch (Exception $exception){
            report($exception);
            return $this->fail($exception->getMessage(), 500);
        }
    }
    public function destroy($id)
    {
        try {
            $booking=Booking::with('compartments')->find($id);
            $booking->compartments()->update(['is_booked' => 0]);
//            $booking->compartments()->sync([]);
            $booking->delete();
            return redirect('booking');

        } catch (Exception $exception){
            report($exception);
        }
    }
    public function listBookedTruck(){
        try{
            $bookings=Booking::with('driver.driver_vehicle.vehicle')->get();
            return view('daily_transaction.booked_truck',compact('bookings'));
        }catch (Exception $exception){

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
                return $this->fail('Customer Location Not Found', 200);
            }
            return $this->ok(DriverListSuggestionAdminResource::collection($drivers));
        } catch (Exception $e) {
            report($e);
            return $this->fail($e->getMessage(), 500);
        }
    }
    public function confirmBooking($id){
        try{
            Booking::find($id)->where('status','pending')->update(['status'=>'confirmed']);
        }catch (Exception $exception){
            report($exception);
        }
    }
    public function cancelBooking($id){
        try{
            Booking::find($id)->where('status','pending')->update(['status'=>'canceled']);
        }catch (Exception $exception){
            report($exception);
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
            if(!$drivers) {
                return $this->fail('Customer Location Not Found', 200);
            }
            return $this->ok(DriverListSuggestionByBookingAdminResource::collection($drivers));
        } catch (Exception $e) {
            report($e);
            return $this->fail($e->getMessage(), 500);
        }
    }
    public function quickBooking($id){
        $booking = Booking::with('customer', 'compartments', 'driver.driver_vehicle.vehicle', 'customer_location','products')->find($id);
        $products = Product::all();
        return view('booking.quickbooking',compact('booking', 'products'));
    }
    public function listQuickBooking(){
        try {
             $quick_booking=Booking::with('quick_booking_products')->where( 'id',request('booking_id'))->get();
             if (!$quick_booking) {
                return $this->fail('Quick Booking Not Found', 200);
            }
            return $this->ok($quick_booking);
        }catch (Exception $exception){
            report($exception);
            return $this->fail($exception->getMessage(),500);
        }
    }
}
