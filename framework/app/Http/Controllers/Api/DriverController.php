<?php

namespace App\Http\Controllers\Api;

use DB;
use Exception;
use Carbon\Carbon;
use App\Model\User;
use App\Model\Order;
use App\Model\Driver;
use Illuminate\Http\Request;
use App\Core\NotificationLib;
use App\Http\Resources\Order\OrderListResource;
use App\Http\Resources\Driver\DriverMobileResource;
use App\Http\Requests\Api\Driver\Profile\DriverUpdateLocationRequest;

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

            if(!$driver) {
                return $this->fail('Driver not found');
            }

            $driver->update($request->only('latitude', 'longitude'));

            $distance = $this->calculateDeliveryDistance($driver->latitude, $driver->longitude);

            // $delivery = Delivery::with('orders')->find($distance['delivery_id']);
            $orders = Order::whereDeliveryId($distance['delivery_id'])->whereStatus('in_progress')->groupBy('customer_location_id')->get();
            // $orders = $delivery->orders()->map(function($order))

            if($distance && (int) $distance['distance'] >= 29 && (int) $distance['distance'] <= 30) {
                $this->sendNotificationForThirtyKm($distance['delivery_id']);

                // Order::whereDeliveryId($distance['delivery_id'])->get()->update([
                //     'arrive_thirty_km_date' => Carbon::now()
                // ]);
            }

            DB::commit();
            return $this->ok('');
        } catch (Exception $e) {
            DB::rollback();
            report($e);
            return $this->fail($e->getMessage(), 500);
        }
    }

    public function calculateDeliveryDistance($latitude, $longitude)
    {
        $orders = Order::whereHas('delivery', function($query) {
            $query->whereStatus(config('delivery.status.start_delivery'));
        })
        ->where('status', 'in_progress')
        ->groupBy('customer_location_id')
        ->get();

        if(!filled($orders)) {
            return [
                'distance' => 0,
                'delivery_id' => ''
            ];
        }

        $delivery_id = $orders->pluck('delivery_id')->unique()->toArray() ?? null;

        $stations = json_decode(json_encode(OrderListResource::collection($orders)));
        $distances = [];
        foreach($stations as $station) {
            $dist = calculateDistance($latitude, $longitude, $station->latitude, $station->longitude);
            array_push($distances, $dist);
        }

        return [
            'distance' => $distances ? min($distances) : 0,
            'delivery_id' => implode('', $delivery_id)
        ];
    }

    public function sendNotificationForThirtyKm($delivery_id = null)
    {
        $user_ids = User::getIdsWhereHasPermission('notification', 'delivery');
        if($user_ids->isNotEmpty()) {
            $data = [
                'title' => [
                    'en' => config('notification.template.en.30km_distance.title')
                ],
                'message' => [
                    'en' => config('notification.template.en.30km_distance.content')
                ]
            ];

            NotificationLib::createAndSend('user', $user_ids->toArray(), $data, 'delivery', $delivery_id);
        }
    }
}
