<?php
namespace App\Http\Controllers;
use App\Http\Resources\Customer\CustomerMobileResource as CustomerList;
use App\Http\Resources\Driver\DriverListSuggestionAdminResource;
use App\Http\Resources\CustomerLocation\CustomerLocationCustomerResource as customerLocations;

use App\Model\Booking;
use App\Model\Customer;
use App\Model\VehicleModel;
use App\Model\CustomerLocation;
use DB;
use Illuminate\Database\Eloquent\Model;
use App\Model\Bookings;
use Zend\Http\Request;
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
    public function createBooking(){

    }
}
