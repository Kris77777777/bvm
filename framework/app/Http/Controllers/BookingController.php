<?php
namespace App\Http\Controllers;

use DB;
use Illuminate\Database\Eloquent\Model;
use App\Model\Bookings;
class BookingController extends Controller
{
    public function index(){
        Bookings::all();

    }
}
