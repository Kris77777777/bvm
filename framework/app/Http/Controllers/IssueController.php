<?php

namespace App\Http\Controllers;

use App\Model\Booking;
use App\Model\Issue;
use App\Model\PrepareDelivery;
use App\Model\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class IssueController extends Controller
{
    public function createPrepareDelivery($delivery_id, Request $request)
    {
        try{
            DB::beginTransaction();

            if($request->trip_issues_id) return redirect()->to('/prepare_delivery/'. $delivery_id . '/edit#issue-tab')->with(['alert_message' => 'Can not add new issue']);

            Issue::create([
                'user_type' => User::class,
                'user_id' => auth()->user()->id,
                'from_type' => PrepareDelivery::class,
                'from_id' => $delivery_id,
                'trip_issue_id' => $request->trip_issue_id,
                'note' => $request->note
            ]);

            DB::commit();
            return redirect()->to('/prepare_delivery/'. $delivery_id . '/edit#issue-tab')->with(['alert_message' => 'Add new issues successfully']);
        }catch (Exception $e) {
            DB::rollBack();
            report($e);
            return back()->with(['alert_message' => 'Can not add new issue']);
        }
    }

    public function createBooking($delivery_id, Request $request)
    {
        try{
            DB::beginTransaction();

            if($request->trip_issues_id) return redirect()->to('/booking/'. $delivery_id . '/edit#issue-tab')->with(['alert_message' => 'Can not add new issue']);

            Issue::create([
                'user_type' => User::class,
                'user_id' => auth()->user()->id,
                'from_type' => Booking::class,
                'from_id' => $delivery_id,
                'trip_issue_id' => $request->trip_issue_id,
                'note' => $request->note
            ]);

            DB::commit();
            return redirect()->to('/booking/'. $delivery_id . '/edit#issue-tab')->with(['alert_message' => 'Add new issues successfully']);
        }catch (Exception $e) {
            DB::rollBack();
            report($e);
            return back()->with(['alert_message' => 'Can not add new issue']);
        }
    }
}
