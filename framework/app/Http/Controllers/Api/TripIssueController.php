<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\Api\Issue\CustomerIssueStoreRequest;
use App\Http\Requests\Api\Issue\DriverIssueStoreRequest;
use App\Http\Controllers\Controller;
use App\Http\Resources\TripIssueResource;
use App\Model\Driver;
use App\Model\Issue;
use App\Model\TripIssue;
use Illuminate\Support\Facades\DB;

class TripIssueController extends Controller
{
    public function listDriver()
    {
        try {

            return $this->ok(TripIssueResource::collection(TripIssue::all()));
        }catch (Exception $e) {
            report($e);
            return $this->fail($e->getMessage(), 500);
        }
    }

//    public function createDriver(DriverIssueStoreRequest $request)
//    {
////        dd($request->data);
////        $i=0;
//        foreach ($request->data as $trip_issue)
//        {
//            dd($trip_issue['name']);
//            TripIssue::create([
//                'name' => $trip_issue['name'],
//                'name_kh' => $trip_issue['name_kh'],
//                'note' => $trip_issue['note'],
//                ''
//            ]);
//        }
//        dd('test');
//        try {
//            DB::BeginTransaction();
//            TripIssue::createDriver($request);
//            DB::commit();
//            return $this->ok('');
//        } catch (Exception $e) {
//            report($e);
//            return $this->fail($e->getMessage(), 500);
//        }
//    }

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
