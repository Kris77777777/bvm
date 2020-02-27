<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\Api\Customer\Auth\CustomerUpdatePasswordRequest;
use App\Http\Requests\Api\Customer\Auth\CustomerUpdateProfileRequest;
use App\Http\Resources\Customer\CustomerMobileResource;
use App\Model\Customer;
use DB;
use Exception;

class CustomerController extends ApiController
{
    public function getProfile()
    {
        try {
            return $this->ok(new CustomerMobileResource(auth()->user()));
        } catch (Exception $e) {
            report($e);
            return $this->fail($e->getMessage(), 500);
        }
    }

    public function updateProfile(CustomerUpdateProfileRequest $request)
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

    public function updatePassword(CustomerUpdatePasswordRequest $request)
    {
        try {
            DB::BeginTransaction();

           if(!Customer::updatePassword($request)) {
                return $this->fail('Invalid old password');
           }

            DB::commit();
            return $this->ok();
        } catch (Exception $e) {
            DB::rollback();
            report($e);
            return $this->fail($e->getMessage(), 500);
        }
    }
}
