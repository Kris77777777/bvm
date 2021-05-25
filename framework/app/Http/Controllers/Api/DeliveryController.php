<?php

namespace App\Http\Controllers\Api;

use DB;
use Exception;
use App\Model\Driver;
use App\Model\Station;
use App\Model\Delivery;
use App\Http\Resources\Delivery\DeliveryListDriverResource;
use App\Http\Resources\Delivery\DeliveryShowDriverResource;
use App\Http\Resources\Delivery\ShowDeliveryStationResource;

class DeliveryController extends ApiController
{
    public function list()
    {
        try {
            $this->getParams();
            $this->params['status'] = request('status');
            $this->params['is_next_day'] = request('is_next_day');
            $deliveries = Delivery::listForDriver($this->params);

            return $this->ok([
                'list' => DeliveryListDriverResource::collection($deliveries['list']),
                'total' => $deliveries['total']
            ]);
        } catch (Exception $e) {
            report($e);
            return $this->fail($e->getMessage(), 500);
        }
    }

    public function show($id)
    {
        try {
            $delivery = Delivery::with('direction')
                    ->with(['orders' => function($q) {
                        $q->groupBy('customer_location_id')->get();
                    }])
                    ->whereIn('status', ['confirmed', 'start_delivery'])
                    ->withCount('orders')
                    ->ownerDriver()
                    ->find($id);

            if(!$delivery) {
                return $this->fail('Delivery not found');
            }

            return $this->ok(new DeliveryShowDriverResource($delivery));
        } catch (Exception $e) {
            report($e);
            return $this->fail($e->getMessage(), 500);
        }
    }

    public function showDeliveryStation($id, $station_id)
    {
        try {
            $delivery = Delivery::whereHas('orders', function($q) use($station_id) {
                        $q->where('customer_location_id', $station_id);
                    })
                    ->with(['orders' => function($q) use ($station_id){
                        $q->where('customer_location_id', $station_id);
                    }])
                    ->whereIn('status', ['confirmed', 'start_delivery'])
                    ->ownerDriver()
                    ->find($id);

            if(!$delivery) {
                return $this->fail('Delivery not found');
            }

            return $this->ok(new ShowDeliveryStationResource($delivery, $station_id));
        } catch (Exception $e) {
            report($e);
            return $this->fail($e->getMessage(), 500);
        }
    }

    public function startDelivery($id)
    {
        try {
            $delivery = Delivery::whereStatus('confirmed')
                        ->ownerDriver()
                        ->find($id);;

            if(!$delivery) {
                return $this->fail('Delivery not found');
            }

            $delivery->update(['status' => 'start_delivery']);

            $delivery->orders()->update([
                'status' => 'in_progress',
                'start_date' => now()
            ]);

            $delivery->trackings()->create([
                'user_id' => auth()->user()->id,
                'user_type' => Driver::class,
                'message' => 'delivery.start_delivery'
            ]);

            return $this->ok('');
        } catch (Exception $e) {
            report($e);
            return $this->fail($e->getMessage(), 500);
        }
    }

    public function returnBack($id)
    {
        try {
            $delivery = Delivery::with(['bookings' => function($q) {
                $q->wherePivot('status', '<>', 'completed');
            }])
                ->find($id);

            if(!$delivery) {
                return $this->fail('Delivery not found');
            }

            if($delivery->bookings->count() == 0) {
                $delivery->update(['status' => 'return']);

                $delivery->trackings()->create([
                    'message' => 'delivery.return'
                ]);
            }

            return $this->ok('');
        } catch (Exception $e) {
            report($e);
            return $this->fail($e->getMessage(), 500);
        }
    }

    public function arrivedInParking($id)
    {
        try{
            $delivery = Delivery::where('status', 'return')->find($id);
            
            if(!$delivery) {
                return $this->fail('Delivery not found');
            }

            $delivery->update(['status' => 'arrived_in_parking']);

            $delivery->trackings()->create([
                'user_id' => auth()->user()->id,
                'user_type' => Driver::class,
                'message' => 'delivery.arrived_in_parking'
            ]);

            $delivery->compartments()->update(['is_booked' => 0]);

            return $this->ok('');
        }catch (Exception $exception){
            report($exception);
            return back()->with('error', 'Can not approve delivery');
        }
    }
}
