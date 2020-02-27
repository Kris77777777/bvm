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
        if($this->products->count()) {
             $products = $this->products->groupBy('id')->map(function ($product) {
                 $product = $product[0];
                 return [
                     'id' => $product->id,
                     'name' => $product->name,
                     'image' => $product->image ? url('uploads/'. $product->image) : null
                 ];
             });
             $amount = $this->compartments->sum('amount');
        } else {
            $amount = 0;
            $products = $this->quick_booking_products->map(function ($product) use (&$amount){
                $amount += $product->pivot->amount;
                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'image' => $product->image ? url('uploads/'. $product->image) : null
                ];
            });
        }

        return $this->only('id', 'expected_at') + [
                'status' => $this->status == 'pending' ? 'pending' : $this->status,
                'booked_at' => DateLib::getMobileDateTimeString($this->created_at),
                'order_code' => '# ' . sprintf("%06d", $this->id),
                'amount' => $amount,
                'products' => $products ?? []
            ];
    }
}
