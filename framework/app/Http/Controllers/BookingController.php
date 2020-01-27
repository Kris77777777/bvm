<?php
namespace App\Http\Controllers;

use DB;
use Illuminate\Database\Eloquent\Model;
use App\Model\Bookings;
class BookingController extends Controller
{
    public function index(){
        $booking=Bookings::all();
    }
    public function create(){
        return view('booking.create');
    }
    public function store(){
        dd('test');
    }
}
