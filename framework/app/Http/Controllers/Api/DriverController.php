<?php

namespace App\Http\Controllers\Api;

use DB;
use Exception;
use Carbon\Carbon;
use App\Model\User;
use App\Model\Order;
use App\Model\Driver;
use App\Model\Station;
use App\Model\Delivery;
use Illuminate\Http\Request;
use App\Core\NotificationLib;
use App\Model\DriverLogsModel;
use App\Http\Resources\Order\OrderListResource;
use App\Http\Resources\Driver\DriverMobileResource;
use App\Http\Requests\Api\Driver\Profile\DriverUpdateLocationRequest;
use Illuminate\Support\Facades\Log;

class DriverController extends ApiController
{
    public function getProfile()
    {
        try {
            return $this->ok(new DriverMobileResource(auth()->user()));
        } catch (Exception $e) {
            report($e);
            return $this->fail($e->getMessage(), 500);
        }
    }

    public function updateProfile(Request $request)
    {
        try {
            DB::BeginTransaction();

            $driver = Driver::updateProfile($request);

            DB::commit();
            return $this->ok(new DriverMobileResource($driver));
        } catch (Exception $e) {
            DB::rollback();
            report($e);
            return $this->fail($e->getMessage(), 500);
        }
    }

    public function updateLocation(DriverUpdateLocationRequest $request)
    {
        try {
            DB::BeginTransaction();
            $driver_id = request()->header('Driver-Id');
            $driver = Driver::find($driver_id);
            $delivery = Delivery::where('driver_id', $driver_id)->whereStatus(config('delivery.status.start_delivery'))->first();
            if (!$driver || !$delivery) {
                return $this->fail('Driver not found');
            }

            $driver->update($request->only('latitude', 'longitude'));

            $distance = $this->calculateDeliveryDistance($delivery->id, $driver->latitude, $driver->longitude);

            if ((float) $distance <= env('DRIVER_DISTANCE_KM', 30) && !$delivery->sent_driver_delivery_notice) {
                $this->sendNotificationForThirtyKm($driver, $delivery->id);
                $delivery->sent_driver_delivery_notice = true;
                $delivery->save();
            }

            DB::commit();

            return $this->ok('');
        } catch (Exception $e) {
            DB::rollback();
            report($e);
            return $this->fail($e->getMessage(), 500);
        }
    }

    public function calculateDeliveryDistance($delivery_id, $latitude, $longitude)
    {
        $orders = Order::whereHas('delivery', function ($query) {
            $query->whereStatus(config('delivery.status.start_delivery'));
        })
        ->where('delivery_id', $delivery_id)
        ->where('status', 'in_progress')
        ->groupBy('customer_location_id')
        ->get();

        if(!filled($orders)) {
            return 0;
        }

        $delivery_id = $orders->pluck('delivery_id')->unique()->toArray() ?? null;
        $stations = json_decode(json_encode(OrderListResource::collection($orders)));
        $distances = [];
        foreach($stations as $station) {
            if($station->latitude && $station->longitude) {
                $dist = calculateDistance($latitude, $longitude, $station->latitude, $station->longitude);
                array_push($distances, $dist);
            }
        }

        return $distances ? min($distances) : 0;
    }

    public function sendNotificationForThirtyKm($driver, $delivery_id = null)
    {
        $station = Station::whereHas('orders', function($q) use ($delivery_id){
            return $q->where('delivery_id', $delivery_id)
                ->where('status', '<>', 'completed');
        })->orderBy('distance')->get()->first();
        Order::where('customer_location_id', $station->id)
            ->where('delivery_id', $delivery_id)->update([
                'arrive_thirty_km_date' => Carbon::now()
            ]);

        DriverLogsModel::create([
            'driver_id' => $driver->id,
            'vehicle_id' => Delivery::find($delivery_id)->vehicle_id ?? null,
            'from_type_id' => $delivery_id,
            'from_type' => Delivery::class,
            'date' => Carbon::now(),
            'description' => replaceAttributes(config('driver_log.template.arrive_30km'), [
                ':driver_name' => $driver->name,
                ':station_name' => $station->name ?? '',
                ':delivery_id' => $delivery_id
            ])
        ]);

        //Send to admin
        $user_ids = User::getIdsWhereHasPermission('notification', 'delivery');
        if($user_ids->isNotEmpty()) {
            $data = [
                'title' => [
                    'en' => config('notification.template.en.30km_distance.title')
                ],
                'message' => [
                    'en' => replaceAttributes(config('notification.template.en.30km_distance.content'), [
                        ':station_name' => $station->name,
                        ':delivery_id' => 'ID ' . $delivery_id
                    ])
                ]
            ];

            NotificationLib::createAndSend('user', $user_ids->toArray(), $data, 'delivery', $delivery_id);
        }

        //Send to driver

        $driver_ids = array(request()->header('Driver-Id'));
        if ($driver_ids) {
            $data = [
                'title' => [
                    'kh' => config('notification.template.kh.30km_distance.title'),
                    'en' => config('notification.template.en.30km_distance.title')
                ],
                'message' => [
                    'kh' => replaceAttributes(config('notification.template.kh.30km_distance.content'), [
                        ':station_name' => $station->name,
                        ':delivery_id' => 'ID #' . $delivery_id
                    ]),
                    'en' => replaceAttributes(config('notification.template.en.30km_distance.content'), [
                        ':station_name' => $station->name,
                        ':delivery_id' => 'ID #' . $delivery_id
                    ])
                ]
            ];

            NotificationLib::createAndSend('driver', $driver_ids, $data, 'delivery', $delivery_id);


            // Get second driver ID
            $delivery = Delivery::find($delivery_id);
            $second_driver_id = $delivery ? $delivery->second_driver_id : null;

            // send to the second driver    
            if ($second_driver_id) {
                $second_driver = Driver::find($second_driver_id);
                $second_driver_ids = array($second_driver->id);
                NotificationLib::createAndSend('driver', $second_driver_ids, $data, 'delivery', $delivery_id);
            } else {
                return 0;
            }
        }
    }
}
