<?php

namespace App\Http\Controllers;

use App\Model\Booking;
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

            if(!$request->feedback) return redirect()->to('/prepare_delivery/'. $delivery_id . '/edit#feedback-tab')->with(['alert_message' => 'Can not add new feedback']);

            Feedback::create([
                'user_type' => User::class,
                'user_id' => auth()->user()->id,
                'from_type' => PrepareDelivery::class,
                'from_id' => $delivery_id,
                'feedback' => $request->feedback
            ]);

            DB::commit();
            return redirect()->to('/prepare_delivery/'. $delivery_id . '/edit#feedback-tab')->with(['alert_message' => 'Add new feedback successfully']);
        }catch (Exception $e) {
            DB::rollBack();
            report($e);
            return back()->with(['alert_message' => 'Can not add new feedback']);
        }
    }

    public function createBooking($delivery_id, Request $request)
    {
        try{
            DB::beginTransaction();

            if(!$request->feedback) return redirect()->to('/booking/'. $delivery_id . '/edit#feedback-tab')->with(['alert_message' => 'Can not add new feedback']);

            Feedback::create([
                'user_type' => User::class,
                'user_id' => auth()->user()->id,
                'from_type' => Booking::class,
                'from_id' => $delivery_id,
                'feedback' => $request->feedback
            ]);

            DB::commit();
            return redirect()->to('/booking/'. $delivery_id . '/edit#feedback-tab')->with(['alert_message' => 'Add new feedback successfully']);
        }catch (Exception $e) {
            DB::rollBack();
            report($e);
            return back()->with(['alert_message' => 'Can not add new feedback']);
        }
    }
}
