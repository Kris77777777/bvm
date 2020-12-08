<?php

namespace App\Http\Controllers\Api;

use App\Http\Resources\Discharge\DischargeListCustomerResource;
use App\Model\Discharge;
use App\Http\Controllers\Controller;
use App\Model\DischargeOrder;

class DischargeController extends Controller
{
    public function listDischargeCustomer()
    {
        try{
            $discharge = Discharge::when(filled( request('type')) ,function($q){
                $q->where('type',request('type'));
            })->get();

            return $this->ok(DischargeListCustomerResource::collection($discharge));
        }catch (Exception $exception){
            report($exception);
            return $this->fail($exception->getMessage(), 500);
        }
    }

    public function storeDischargeCustomer($id)
    {
        try {
            foreach (request('discharge_ids') as $discharge_id){
                DischargeOrder::create([
                    'discharge_id' => $discharge_id,
                    'order_id' => $id
                ]);
             }
            return $this->ok('');
        }catch (Exception $exception)
        {
            report($exception);
            return $this->fail($exception->getMessage(), 500);
        }
    }
}
