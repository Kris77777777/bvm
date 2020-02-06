<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\Api\Feedback\CustomerFeedbackStoreRequest;
use App\Http\Requests\Api\Feedback\DriverFeedbackStoreRequest;
use App\Model\Feedback;
use DB;
use Exception;

class FeedbackController extends ApiController
{
    public function createCustomer(CustomerFeedbackStoreRequest $request)
    {
        try {
            DB::BeginTransaction();
            Feedback::createCustomer($request);
            DB::commit();
            return $this->ok('');
        } catch (Exception $e) {
            report($e);
            return $this->fail($e->getMessage(), 500);
        }
    }

    public function createDriver(DriverFeedbackStoreRequest $request)
    {
        try {
            DB::BeginTransaction();
            Feedback::createDriver($request);
            DB::commit();
            return $this->ok('');
        } catch (Exception $e) {
            report($e);
            return $this->fail($e->getMessage(), 500);
        }
    }
}
