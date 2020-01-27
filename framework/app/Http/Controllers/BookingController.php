<?php
namespace App\Http\Controllers;

use App\Http\Resources\Driver\DriverListSuggestionAdminResource;
use App\Model\Booking;
use App\Model\VehicleModel;
use DB;
use Illuminate\Database\Eloquent\Model;
use App\Model\Bookings;

class BookingController extends Controller
{
    public function index(){
        Bookings::all();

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
