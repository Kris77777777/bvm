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

class BookingController extends Controller
{
    public function index(){
        $booking=Bookings::all();
    }
    public function create(){
        //$customers=CustomerList::collection(Customer::all());
        return view('booking.create');
    }
    public function store(){
        dd('test');
    }
    public function listLocation(){
        $customerLocations=customerLocations::collection(CustomerLocation::all());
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
