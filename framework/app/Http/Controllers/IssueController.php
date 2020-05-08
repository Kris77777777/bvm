<?php

namespace App\Http\Controllers;

use App\Model\Booking;
use App\Model\BookingCompartment;
use App\Model\CanceledPrepareDeliveryBooking;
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

            if(!$request->trip_issue_id) return back()->with(['error' => 'Can not add new issue']);

            Issue::create([
                'user_type' => User::class,
                'user_id' => auth()->user()->id,
                'from_type' => PrepareDelivery::class,
                'from_id' => $delivery_id,
                'trip_issue_id' => $request->trip_issue_id,
                'note' => $request->note
            ]);

            DB::commit();
            return redirect()->to('/prepare_delivery/'. $delivery_id . '/edit#issue-tab')->with(['success' => 'Add new issues successfully']);
        }catch (Exception $e) {
            DB::rollBack();
            report($e);
            return back()->with(['error' => 'Can not add new issue']);
        }
    }

    public function createBooking($booking_id, Request $request)
    {
        try{
            DB::beginTransaction();

            if(!$request->trip_issue_id) return back()->with(['error' => 'Can not add new issue']);

            Issue::create([
                'user_type' => User::class,
                'user_id' => auth()->user()->id,
                'from_type' => Booking::class,
                'from_id' => $booking_id,
                'trip_issue_id' => $request->trip_issue_id,
                'note' => $request->note
            ]);

            DB::commit();
            return redirect()->to('/booking/'. $booking_id . '/edit#issue-tab')->with(['success' => 'Add new issue successfully']);
        }catch (Exception $e) {
            DB::rollBack();
            report($e);
            return back()->with(['error' => 'Can not add new issue']);
        }
    }

    public function createSaleOrderDelivery($sale_order_id, Request $request)
    {
        try{
            DB::beginTransaction();

            $delivery = PrepareDelivery::find($request->delivery_id);

            if(!$request->trip_issue_id || !$delivery) return back()->with(['error' => 'Can not add new issue']);

            Issue::create([
                'user_type' => User::class,
                'user_id' => auth()->user()->id,
                'from_type' => $delivery->status == 'canceled' ? CanceledPrepareDeliveryBooking::class : BookingCompartment::class,
                'from_id' => $sale_order_id,
                'trip_issue_id' => $request->trip_issue_id,
                'note' => $request->note
            ]);

            DB::commit();
            return redirect()->to('/prepare_delivery/'. $request->delivery_id . '/edit')->with(['success' => 'Add new issues successfully']);
        }catch (Exception $e) {
            DB::rollBack();
            report($e);
            return back()->with(['error' => 'Can not add new issue']);
        }
    }

    public function createSaleOrderBooking($sale_order_id, Request $request)
    {
        try{
            DB::beginTransaction();

            if(!$request->trip_issue_id || !$request->booking_id) return back()->with(['error' => 'Can not add new issue']);

            Issue::create([
                'user_type' => User::class,
                'user_id' => auth()->user()->id,
                'from_type' => BookingCompartment::class,
                'from_id' => $sale_order_id,
                'trip_issue_id' => $request->trip_issue_id,
                'note' => $request->note
            ]);

            DB::commit();
            return redirect()->to('/booking/'. $request->booking_id . '/edit')->with(['success' => 'Add new issue successfully']);
        }catch (Exception $e) {
            DB::rollBack();
            report($e);
            return back()->with(['error' => 'Can not add new issue']);
        }
    }
}
