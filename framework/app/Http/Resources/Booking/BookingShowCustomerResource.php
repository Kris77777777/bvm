<?php

namespace App\Http\Resources\Booking;

use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class BookingShowCustomerResource extends JsonResource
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
        if(filled($this->products)) {
            foreach ($this->products as $product) {
                $amount = $this->compartments->firstWhere('id', $product->pivot->compartment_id)->amount;

                if(isset($products[$product->id])) {
                    $products[$product->id]['amount'] += $amount;
                } else {
                    $products[$product->id] = [
                        'id' => $product->id,
                        'name' => $product->name,
                        'image' => $product->image,
                        'code' => $product->code,
                        'amount' => $amount
                    ];
                }
            }
            $total_quantity = $this->compartments->sum('amount');
        } else {
            $total_quantity = 0;
            foreach ($this->quick_booking_products as $product) {
                $total_quantity += $product->pivot->amount;
                $products[$product->id] = [
                    'id' => $product->id,
                    'name' => $product->name,
                    'image' => $product->image ? url('uploads/'. $product->image) : null,
                    'code' => $product->code,
                    'amount' => $product->pivot->amount
                ];
            }
        }

        return $this->only('id', 'expected_at', 'status') + [
            'booking_at' => Carbon::parse($this->created_at)->format('Y-m-d H:i:s'),
            'total_quantity' => $total_quantity,
            'products' => $products
        ];
    }
}
