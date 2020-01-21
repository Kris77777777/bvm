<?php

namespace App\Http\Controllers\Api;

use App\Http\Resources\Customer\CustomerMobileResource;
use App\Http\Resources\CustomerLocation\CustomerLocationCustomerResource;
use App\Model\Customer;
use App\Model\CustomerLocation;
use DB;
use Exception;
use Illuminate\Http\Request;

class CustomerLocationController extends ApiController
{
    public function listCustomer()
    {
        try {
            $this->getParams();
            return $this->ok(CustomerLocationCustomerResource::collection(CustomerLocation::listCustomer($this->params)));
        } catch (Exception $e) {
            report($e);
            return $this->fail($e->getMessage(), 500);
        }
    }
}
