<?php

namespace App\Http\Controllers\Api;

use DB;
use Exception;
use Carbon\Carbon;
use App\Model\User;
use App\Model\Driver;
use App\Model\Station;
use App\Model\Delivery;
use App\Core\NotificationLib;
use App\Model\DriverLogsModel;
use App\Http\Resources\Order\OrderListResource;
use App\Http\Resources\Delivery\DeliveryListDriverResource;
use App\Http\Resources\Delivery\DeliveryShowDriverResource;
use App\Http\Resources\Delivery\ShowDeliveryStationResource;

class DeliveryController extends ApiController
{
    public function list()
    {
        try {
            $this->getParams();
            $this->params['status'] = request('status') ? [request('status')] : ['confirmed', 'start_delivery'];
            $this->params['is_next_day'] = request('is_next_day') ?? '';
            $this->params['period'] = '';
            $this->params['from_date'] = '';
            $this->params['to_date'] = '';
            $this->params['is_report'] = false;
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
                        $q->orderBy('distance', 'asc')
                            ->groupBy('customer_location_id')
                            ->get();
                    }])
                    ->whereIn('status', [config('delivery.status.confirmed'), config('delivery.status.start_delivery')])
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
                    ->whereIn('status', [config('delivery.status.confirmed'), config('delivery.status.start_delivery')])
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
            DB::beginTransaction();
            $delivery = Delivery::whereStatus(config('delivery.status.confirmed'))
                        ->ownerDriver()
                        ->find($id);

            if(!$delivery) {
                return $this->fail('Delivery not found');
            }

            $delivery->update(['status' => config('delivery.status.start_delivery')]);

            $delivery->orders()->update([
                'status' => 'in_progress',
                'start_date' => now()
            ]);

            $delivery->trackings()->create([
                'user_id' => auth()->user()->id,
                'user_type' => Driver::class,
                'message' => 'delivery.start_delivery'
            ]);
            
            DriverLogsModel::create([
                'driver_id' => $delivery->driver_id,
                'vehicle_id' => $delivery->vehicle_id,
                'from_type_id' => $id,
                'from_type' => Delivery::class,
                'date' => Carbon::now(),
                'description' => replaceAttributes(config('driver_log.template.start_delivery'), [
                    ':driver_name' => auth()->user()->name,
                    ':delivery_id' => $id
                ])
            ]);

            $user_ids = User::getIdsWhereHasPermission('notification', 'delivery', auth()->user()->id);
            if($user_ids->isNotEmpty()) {
                $data = [
                    'title' => [
                        'en' => config('notification.template.en.start_delivery.title')
                    ],
                    'message' => [
                        'en' => config('notification.template.en.start_delivery.content')
                    ]
                ];

                NotificationLib::createAndSend('user', $user_ids->toArray(), $data, 'delivery', $delivery->id);
            }
            DB::commit();

            return $this->ok([
                'delivery_id' => $delivery->id ?? '',
                'station_id' => $delivery->orders()->first()->customer_location_id ?? ''
            ]);
        } catch (Exception $e) {
            report($e);
            return $this->fail($e->getMessage(), 500);
        }
    }

    public function completeDelivery($id)
    {
        try {
            DB::beginTransaction();
            $delivery = Delivery::whereStatus(config('delivery.status.start_delivery'))
                        ->ownerDriver()
                        ->find($id);

            if(!$delivery) {
                return $this->fail('Delivery not found');
            }

            $delivery->trackings()->create([
                'message' => 'delivery.completed'
            ]);

            $delivery->vehicle()->update([
                'travel_status' => config('vehicle.status.return')
            ]);

            $delivery->compartments()->update([
                'is_booked' => false
            ]);

            $max_distance = Station::whereHas('orders', function($q) use ($delivery){
                    return $q->where('delivery_id', $delivery->id)
                        ->where('status', 'completed');
                })->get()->max('distance'); //km

            $delivery->update([
                'status' => config('delivery.status.completed'),
                'max_delivery_distance' => $max_distance ?? 0
                ]);            

            $mileage = $delivery->vehicle->mileage + (convertKmToMile($max_distance ?? 0) * 2);

            $delivery->vehicle->update([
                'mileage' => $mileage
            ]);

            DriverLogsModel::create([
                'driver_id' => $delivery->driver_id,
                'vehicle_id' => $delivery->vehicle_id,
                'from_type_id' => $id,
                'from_type' => Delivery::class,
                'date' => Carbon::now(),
                'description' => replaceAttributes(config('driver_log.template.complete_delivery'), [
                    ':driver_name' => auth()->user()->name,
                    ':delivery_id' => $id
                ])
            ]);

            $user_ids = User::getIdsWhereHasPermission('notification', 'delivery', auth()->user()->id);
            if($user_ids->isNotEmpty()) {
                $data = [
                    'title' => [
                        'en' => config('notification.template.en.complete_delivery.title')
                    ],
                    'message' => [
                        'en' => config('notification.template.en.complete_delivery.content')
                    ]
                ];

                NotificationLib::createAndSend('user', $user_ids->toArray(), $data, 'delivery', $delivery->id);
            }
            DB::commit();

            return $this->ok('');
        } catch (Exception $e) {
            return $this->fail($e->getMessage(), 500);
        }
    }
}
