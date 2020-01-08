<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\Api\Feedback\CustomerFeedbackStoreRequest;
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
}
