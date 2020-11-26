<?php

namespace App\Http\Controllers\Api;

use App\Http\Resources\Delivery\DeliveryListDriverResource;
use App\Http\Resources\Delivery\DeliveryShowDriverResource;
use App\Model\Delivery;
use DB;
use Exception;

class DeliveryController extends ApiController
{
    public function listDriver()
    {
        try {
            $this->getParams();
            $this->params['status'] = request('status');
            $this->params['from_date'] = request('from_date');
            $this->params['to_date'] = request('to_date');

            return $this->ok(DeliveryListDriverResource::collection(Delivery::listDriver($this->params)));
        } catch (Exception $e) {
            report($e);
            return $this->fail($e->getMessage(), 500);
        }
    }

    public function showDriver($id)
    {
        try {
            $delivery = Delivery::with('orders', 'direction')->withCount('orders')->ownerDriver()->find($id);

            if(!$delivery) {
                return $this->fail('Delivery not found');
            }

            return $this->ok(new DeliveryShowDriverResource($delivery));
        } catch (Exception $e) {
            report($e);
            return $this->fail($e->getMessage(), 500);
        }
    }

    public function startDriver($id)
    {
        try {
            $delivery = Delivery::startDriver($id);

            if(!$delivery) {
                return $this->fail('Delivery not found');
            }

            return $this->ok();
        } catch (Exception $e) {
            report($e);
            return $this->fail($e->getMessage(), 500);
        }
    }
}
