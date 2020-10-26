<?php

namespace App\Http\Controllers\Api;

use App\Http\Resources\Discharge\DischargeListCustomerResource;
use App\Model\Discharge;
use App\Http\Controllers\Controller;
use App\Model\DischargeDelivery;

class DischargeController extends Controller
{
    public function listDischargeCustomer()
    {
        try{
            $discharge=Discharge::all();

            return $this->ok(DischargeListCustomerResource::collection($discharge));
        }catch (Exception $exception){
            report($exception);
            return $this->fail($exception->getMessage(), 500);
        }
    }

    public function storeDischargeCustomer($id)
    {
        try{
            DischargeDelivery::create([
                'discharge_id' => request('discharge_id'),
                'delivery_id' => $id
            ]);
            return $this->ok('');
        }catch (Exception $exception)
        {
            report($exception);
            return $this->fail($exception->getMessage(), 500);
        }
    }
}
