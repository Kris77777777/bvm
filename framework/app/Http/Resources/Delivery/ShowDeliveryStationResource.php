<?php

namespace App\Http\Resources\Delivery;

use App\Model\Order;
use App\Core\DateLib;
use App\Model\Station;
use App\Model\Delivery;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Order\OrderProductListResource;

class ShowDeliveryStationResource extends JsonResource
{
    private $station_id;
    
    public function __construct($resource, $station_id = null) {
        $this->resource = $resource;
        $this->station_id = $station_id;
    }
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        $orders = OrderProductListResource::collection($this->orders);
        $station = Station::find($this->station_id);
        $last_order = Order::whereDeliveryId($this->id)->latest('id')->first();
        $start_date = $orders->unique('start_date')->pluck('start_date')->toArray();
        $drop_off_date = $orders->unique('drop_off_date')->pluck('drop_off_date')->toArray();
        $arrive_date = $orders->unique('arrive_date')->pluck('arrive_date')->toArray();
        $finish_date = $orders->unique('finish_date')->pluck('finish_date')->toArray();
        $arrive_thirty_km_date = $orders->unique('arrive_thirty_km_date')->pluck('arrive_thirty_km_date')->toArray();
        $station_status = $orders->unique('status')->pluck('status')->toArray();
        $customer_name = $station ? (app()->getLocale() == 'km' ? $station->customer->name_kh : $station->customer->name) : '';

        return [
            'delivery_id' => (int) $this->id,
            'status' => $this->status ?? '',
            'station_id' => $this->station_id ?? '',
            'station_status' => implode('', $station_status) ?? '',
            'station' => $station ? $station->name : '',
            'customer' => $customer_name,
            'phone_number' => $station ? $station->customer->phone_number : '',
            'total_amount' => numeric_format(collect(json_decode(json_encode($orders)))->sum('amount')) ?? 0,
            'start_date' => $start_date ? DateLib::convertDatetoString(implode('', $start_date), 'd-m-y h:i') : '',
            'arrive_thirty_km_date' => $arrive_thirty_km_date ? DateLib::convertDatetoString(implode('', $arrive_thirty_km_date), 'd-m-y h:i') : '',
            'arrive_date' => $arrive_date ? DateLib::convertDatetoString(implode('', $arrive_date), 'd-m-y h:i') : '',
            'drop_off_date' => $drop_off_date ? DateLib::convertDatetoString(implode('', $drop_off_date), 'd-m-y h:i') : '',
            'finish_date' => $finish_date ? DateLib::convertDatetoString(implode('', $finish_date), 'd-m-y h:i') : '',
            'is_latest' => $last_order->customer_location_id == $this->station_id ? true : false,
            'orders' => $orders ?? [],
            'latitude' => $station ? $station->latitude : '',
            'longitude' => $station ? $station->longitude : '',
        ];
    }
}
