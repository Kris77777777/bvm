<?php

namespace App\Http\Controllers\Api;

use App\Http\Resources\Customer\CustomerMobileResource;
use App\Http\Resources\Prodcut\CustomerProductResource;
use App\Model\Customer;
use App\Model\Product;
use DB;
use Exception;
use Illuminate\Http\Request;

class ProductController extends ApiController
{
    public function listCustomer()
    {
        try {
            $this->getParams();
            return $this->ok(CustomerProductResource::collection(Product::listCustomer($this->params)));
        } catch (Exception $e) {
            report($e);
            return $this->fail($e->getMessage(), 500);
        }
    }

    public function updateProfile(Request $request)
    {
        try {
            DB::BeginTransaction();

            $customer = Customer::updateProfile($request);

            DB::commit();
            return $this->ok(new CustomerMobileResource($customer));
        } catch (Exception $e) {
            DB::rollback();
            report($e);

            return $this->fail($e->getMessage(), 500);
        }
    }
}
