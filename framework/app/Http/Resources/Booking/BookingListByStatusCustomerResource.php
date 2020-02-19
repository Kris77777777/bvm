<?php

namespace App\Http\Resources\Booking;

use App\Core\DateLib;
use Illuminate\Http\Resources\Json\JsonResource;

class BookingListByStatusCustomerResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return $this->only('id', 'expected_at') + [
                'status' => $this->status == 'booked' ? 'pending' : $this->status,
                'booked_at' => DateLib::getMobileDateTimeString($this->created_at),
                'order_code' => '# ' . sprintf("%06d", $this->id),
                'amount' => $this->compartments->sum('amount'),
                'products' => $this->products->groupBy('id')->map(function ($product) {
                    $product = $product[0];
                    return [
                        'id' => $product->id,
                        'name' => $product->name,
                        'image' => url('uploads/'. $this->image)
                    ];
                })
            ];
    }
}
