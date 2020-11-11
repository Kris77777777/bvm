<?php

namespace App\Http\Resources\Booking;

use App\Core\DateLib;
use App\Model\Compartment;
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
        $products = [];

        foreach ($this->products as $product) {
            $amount = $product->pivot->amount ?? Compartment::withTrashed()->find($product->pivot->compartment_id)->amount;

            if(isset($products[$product->id])) {
                $products[$product->id]['amount'] += $amount;

                continue;
            }

            $products[$product->id] = [
                'id' => $product->id,
                'name' => $product->name,
                'image' => $product->image ? url('uploads/'. $product->image) : null,
                'amount' => $amount
            ];
        }

        return $this->only('id', 'status') + [
                'expected_delivery_at' => $this->expected_at,
                'booked_date' => DateLib::getMobileDateTimeString($this->created_at),
                'booking_code' => '# ' . sprintf("%06d", $this->id),
                'products' => $products
            ];
    }
}
