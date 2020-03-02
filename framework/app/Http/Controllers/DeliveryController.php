<?php

namespace App\Http\Controllers;

use App\Model\PartsModel;
use App\Model\PartStock;
use Illuminate\Http\Request;
use Validator;

class DeliveryController extends Controller {
    public function listBookedTruck(){
        dd('list Booked truck');
    }
    public function prepareDelivery(){
        return view('booking.prepare_delivery');
    }
    public function listTruck(){
        dd('list truck');
    }
}