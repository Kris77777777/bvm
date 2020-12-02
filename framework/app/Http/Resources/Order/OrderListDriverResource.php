<?php

namespace App\Http\Resources\Order;

use App\Core\DateLib;
use App\Model\Compartment;
use App\Model\CustomerLocation;
use App\Model\Product;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\CustomerLocation\CustomerLocationDriverResource;
use App\Http\Resources\Customer\CustomerShowDriverResource;
use App\Http\Resources\Product\ProductShowDriverResource;
use App\Http\Resources\Compartment\CompartmentListDriverResource;
class OrderListDriverResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return $this->only('id', 'status', 'amount') + [
            'start_date' => DateLib::getMobileDateTimeString($this->start_date),
            'approaching_date' => DateLib::getMobileDateTimeString($this->approaching_date),
            'arrive_date' => DateLib::getMobileDateTimeString($this->arrive_date),
            'discharge_date' => DateLib::getMobileDateTimeString($this->discharge_date),
            'finish_date' => DateLib::getMobileDateTimeString($this->finish_date),
            'customer_location' => new CustomerLocationDriverResource($this->customer_location),
            'customer' => new CustomerShowDriverResource($this->customer_location->customer),
            'product' => new ProductShowDriverResource($this->product),
            'compartment' => new CompartmentListDriverResource($this->compartment)
            
        ];

    }
}
