<?php
namespace App\Http\Controllers;

use App\Model\Order;
use App\Model\Delivery;
use App\Model\User;
use DB;
use Exception;

class SaleOrderController extends Controller
{
    public function approaching($id)
    {
        try {
            DB::BeginTransaction();

            $order = Order::where('status', 'in_progress')->find($id);

            if(!$order) {
                return back()->with(['error' => 'Order found.']);
            }

            $order->update(['status' => 'approaching','approaching_date' => now()]);

            $order->trackings()->create([
                'user_id' => auth()->user()->id,
                'user_type' => User::class,
                'message' => 'order.approaching',
                'note' => request('note')
            ]);

            session()->put('success', 'Order update status successfully');

            DB::commit();
            return redirect()->to('delivery/' . $order->delivery_id .'/edit');
        } catch (Exception $e) {
            DB::rollback();
            report($e);
            return back()->with(['error' => 'Can not update status order']);
        }
    }

    public function arrive($id)
    {
        try {
            DB::BeginTransaction();

            $order = Order::whereIn('status', ['in_progress', 'approaching'])->find($id);

            if(!$order) {
                return back()->with(['error' => 'Order found.']);
            }

            $order->update(['status' => 'arrived','arrive_date' => now()]);

            $order->trackings()->create([
                'user_id' => auth()->user()->id,
                'user_type' => User::class,
                'message' => 'order.arrived',
                'note' => request('note')
            ]);

            session()->put('success', 'Order update status successfully');

            DB::commit();
            return redirect()->to('delivery/' . $order->delivery_id .'/edit');
        } catch (Exception $e) {
            DB::rollback();
            report($e);
            return back()->with(['error' => 'Can not update status order']);
        }
    }

    public function discharge($id)
    {
        try {
            DB::BeginTransaction();

            $order = Order::where('status', 'arrived')->find($id);

            if(!$order) {
                return back()->with(['error' => 'Order found.']);
            }

            $order->update(['status' => 'discharged','discharge_date' => now()]);

            $order->trackings()->create([
                'user_id' => auth()->user()->id,
                'user_type' => User::class,
                'message' => 'order.discharged',
                'note' => request('note')
            ]);

            session()->put('success', 'Order update status successfully');

            DB::commit();
            return redirect()->to('delivery/' . $order->delivery_id .'/edit');
        } catch (Exception $e) {
            DB::rollback();
            report($e);
            return back()->with(['error' => 'Can not update status order']);
        }
    }

    public function complete($id)
    {
        try {
            DB::BeginTransaction();

            $order = Order::where('status', 'discharged')->find($id);

            if(!$order) {
                return back()->with(['error' => 'Order found.']);
            }

            $order->update(['status' => 'completed' ,'finish_date' => now()]);

            $order->trackings()->create([
                'user_id' => auth()->user()->id,
                'user_type' => User::class,
                'message' => 'order.completed',
                'note' => request('note')
            ]);

            $delivery = Delivery::with(['bookings' => function($q) {
                $q->wherePivot('status', '<>', 'completed');
            }])
                ->find($order->delivery_id);

            if($delivery->bookings->count() == 0) {
                $delivery->update(['status' => 'return']);

                $delivery->trackings()->create([
                    'message' => 'delivery.return'
                ]);
            }

            session()->put('success', 'Order update status successfully');

            DB::commit();
            return redirect()->to('delivery/' . $order->delivery_id .'/edit');
        } catch (Exception $e) {
            DB::rollback();
            report($e);
            return back()->with(['error' => 'Can not update status order']);
        }
    }
}
