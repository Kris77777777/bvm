<?php

namespace App\Http\Requests;


use Illuminate\Validation\Rule;
use App\Http\Requests\Api\DefaultFormRequest;

class DeliveryStoreRequest extends DefaultFormRequest
{
	public function rules() {
        $rules = [
            'vehicle_id' => 'required',
            'selected_orders' => 'required|array',
            'delivery_date' => 'required',
            'expect_return_date' => 'required',
            'driver_id' => 'required',
            'expect_complete_delivery_date' => 'required',
        ];
        if($this->id) {
            $rules['trip_order'] = [
                'required', Rule::unique('deliveries')->where(function($query) {
                    $query->whereNull('deleted_at')
                        ->where('id', '<>', $this->id)
                          ->where('driver_id', $this->driver_id)
                          ->where('status', '<>', 'completed');
                })
            ];
        }else {
            $rules['trip_order'] = [
                'required', Rule::unique('deliveries')->where(function($query) {
                    $query->whereNull('deleted_at')
                          ->where('driver_id', $this->driver_id)
                          ->where('status', '<>', 'completed');
                })
            ];
        }

        return $rules;
	}

	public function messages()
    {
        return [
            'selected_order.required' => 'Orders filed is required',
            'selected_order.array' => 'Orders filed must be array',
            'trip_order.unique' => 'You cannot assign trip order '.$this->trip_order.' to this driver because this trip order not completed yet.'
        ];
    }
}
