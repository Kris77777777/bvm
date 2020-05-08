<?php

namespace App\Http\Controllers;

use App\Model\Booking;
use App\Model\BookingCompartment;
use App\Model\CanceledPrepareDeliveryBooking;
use App\Model\Feedback;
use App\Model\PrepareDelivery;
use App\Model\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FeedbackController extends Controller
{
    public function createPrepareDelivery($delivery_id, Request $request)
    {
        try{
            DB::beginTransaction();

            if(!$request->feedback) return back()->with(['error' => 'Can not add new feedback']);

            Feedback::create([
                'user_type' => User::class,
                'user_id' => auth()->user()->id,
                'from_type' => PrepareDelivery::class,
                'from_id' => $delivery_id,
                'feedback' => $request->feedback
            ]);

            DB::commit();
            return redirect()->to('/prepare_delivery/'. $delivery_id . '/edit#feedback-tab')->with(['success' => 'Add new feedback successfully']);
        }catch (Exception $e) {
            DB::rollBack();
            report($e);
            return back()->with(['error' => 'Can not add new feedback']);
        }
    }

    public function createBooking($delivery_id, Request $request)
    {
        try{
            DB::beginTransaction();

            if(!$request->feedback) return back()->with(['error' => 'Can not add new feedback']);

            Feedback::create([
                'user_type' => User::class,
                'user_id' => auth()->user()->id,
                'from_type' => Booking::class,
                'from_id' => $delivery_id,
                'feedback' => $request->feedback
            ]);

            DB::commit();
            return redirect()->to('/booking/'. $delivery_id . '/edit#feedback-tab')->with(['success' => 'Add new feedback successfully']);
        }catch (Exception $e) {
            DB::rollBack();
            report($e);
            return back()->with(['error' => 'Can not add new feedback']);
        }
    }

    public function createSaleOrderDelivery($sale_order_id, Request $request)
    {
        try{
            DB::beginTransaction();

            $delivery = PrepareDelivery::find($request->delivery_id);

            if(!$request->feedback || !$delivery) return back()->with(['error' => 'Can not add new feedback']);

            Feedback::create([
                'user_type' => User::class,
                'user_id' => auth()->user()->id,
                'from_type' => $delivery->status == 'canceled' ? CanceledPrepareDeliveryBooking::class : BookingCompartment::class,
                'from_id' => $sale_order_id,
                'feedback' => $request->feedback
            ]);

            DB::commit();
            return redirect()->to('/prepare_delivery/'. $request->delivery_id . '/edit')->with(['success' => 'Add new feedback successfully']);
        }catch (Exception $e) {
            DB::rollBack();
            report($e);
            return back()->with(['error' => 'Can not add new feedback']);
        }
    }

    public function createSaleOrderBooking($sale_order_id, Request $request)
    {
        try{
            DB::beginTransaction();

            if(!$request->trip_feedback_id || !$request->booking_id) return back()->with(['error' => 'Can not add new feedback']);

            Feedback::create([
                'user_type' => User::class,
                'user_id' => auth()->user()->id,
                'from_type' => BookingCompartment::class,
                'from_id' => $sale_order_id,
                'trip_feedback_id' => $request->trip_feedback_id,
                'note' => $request->note
            ]);

            DB::commit();
            return redirect()->to('/booking/'. $request->booking_id . '/edit')->with(['success' => 'Add new feedback successfully']);
        }catch (Exception $e) {
            DB::rollBack();
            report($e);
            return back()->with(['error' => 'Can not add new feedback']);
        }
    }
}
