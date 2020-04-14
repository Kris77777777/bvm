<?php

namespace App\Http\Controllers\Api;

use App\Http\Resources\PrepareDelivery\PrepareDeliveryListDriverResource;
use App\Http\Resources\PrepareDelivery\PrepareDeliveryShowDriverResource;
use App\Model\PrepareDelivery;
use DB;
use Exception;

class PrepareDeliveryController extends ApiController
{
    public function listDriver()
    {
        try {
            $this->getParams();
            $this->params['status'] = request('status');

            return $this->ok(PrepareDeliveryListDriverResource::collection(PrepareDelivery::listDriver($this->params)));
        } catch (Exception $e) {
            report($e);
            return $this->fail($e->getMessage(), 500);
        }
    }

    public function showDriver($id)
    {
        try {
            $prepare_delivery = PrepareDelivery::with('bookings', 'direction')->ownerDriver()->find($id);

            if(!$prepare_delivery) {
                return $this->fail('Prepare Delivery not found');
            }

            return $this->ok(new PrepareDeliveryShowDriverResource($prepare_delivery));
        } catch (Exception $e) {
            report($e);
            return $this->fail($e->getMessage(), 500);
        }
    }

    public function startDriver($id)
    {
        try {
            $prepare_delivery = PrepareDelivery::startDriver($id);

            if(!$prepare_delivery) {
                return $this->fail('Prepare Delivery not found');
            }

            return $this->ok();
        } catch (Exception $e) {
            report($e);
            return $this->fail($e->getMessage(), 500);
        }
    }
}
