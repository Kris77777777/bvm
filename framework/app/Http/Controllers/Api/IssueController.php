<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\Api\Issue\CustomerIssueStoreRequest;
use App\Http\Requests\Api\Issue\DriverIssueStoreRequest;
use App\Model\Issue;
use DB;
use Exception;

class IssueController extends ApiController
{
    public function createCustomer(CustomerIssueStoreRequest $request)
    {
        try {
            DB::BeginTransaction();
            Issue::createCustomer($request);
            DB::commit();
            return $this->ok('');
        } catch (Exception $e) {
            report($e);
            return $this->fail($e->getMessage(), 500);
        }
    }

    public function createDriver(DriverIssueStoreRequest $request)
    {
        try {
            DB::BeginTransaction();
            Issue::createDriver($request);
            DB::commit();
            return $this->ok('');
        } catch (Exception $e) {
            report($e);
            return $this->fail($e->getMessage(), 500);
        }
    }
}
