<?php

namespace App\Http\Controllers\Api;

use App\Http\Resources\Customer\CustomerVehicleSuggestionResource;
use App\Model\VehicleModel;
use DB;
use Exception;

class VehicleController extends ApiController
{
    public function listSuggestionCustomer()
    {
        try {
            $this->getParams();
            $this->params['customer_location_id'] = request()->get('customer_location_id');

            $vehicles = VehicleModel::listSuggestionCustomer($this->params);

            if(!$vehicles) {
                return $this->fail('Customer Location Not Found');
            }

            return $this->ok(CustomerVehicleSuggestionResource::collection(VehicleModel::listSuggestionCustomer($this->params)));
        } catch (Exception $e) {
            report($e);
            return $this->fail($e->getMessage(), 500);
        }
    }
}
