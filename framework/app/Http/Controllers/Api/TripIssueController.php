<?php

namespace App\Http\Controllers\Api;

use App\Model\Issue;
use App\Model\Driver;
use App\Model\Booking;
use App\Model\TripIssue;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Http\Resources\TripIssue\TripIssueResource;
use App\Http\Requests\Api\Issue\DriverIssueStoreRequest;

class TripIssueController extends ApiController
{
    public function index()
    {
        try {
            $this->getParams();
            $trip_issues = TripIssue::list($this->params);

            return $this->ok([
                'list' => TripIssueResource::collection($trip_issues['list']),
                'total' => $trip_issues['total']
            ]);
        }catch (Exception $e) {
            return $this->fail($e->getMessage(), 500);
        }
    }

    public function store(DriverIssueStoreRequest $request)
    {
        try {
            DB::BeginTransaction();

            Issue::create([
                'user_type' => Driver::class,
                'user_id' => auth()->user()->id ?? null,
                'from_type' => Booking::class,
                'from_id' => $request->delivery_id,
                'trip_issue_id' => $request->trip_issue_id,
            ]);

            DB::commit();

            return $this->ok('');
        } catch (Exception $e) {
            return $this->fail($e->getMessage(), 500);
        }
    }
}
