<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\Api\Driver\Profile\DriverUpdateProfileRequest;
use App\Http\Resources\Driver\DriverMobileResource;
use App\Model\Driver;
use DB;
use Exception;

class DriverController extends ApiController
{
    public function getProfile()
    {
        try {
            return $this->ok(new DriverMobileResource(auth()->user()));
        } catch (Exception $e) {
            report($e);
            return $this->fail($e->getMessage(), 500);
        }
    }

    public function updateProfile(DriverUpdateProfileRequest $request)
    {
        try {
            DB::BeginTransaction();

            $driver = Driver::updateProfile($request);

            DB::commit();
            return $this->ok(new DriverMobileResource($driver));
        } catch (Exception $e) {
            DB::rollback();
            report($e);
            return $this->fail($e->getMessage(), 500);
        }
    }
}
