<?php
namespace App\Http\Controllers;

use App\Model\Notification;
use App\Model\ServiceReminderModel;
use App\Model\User;
use App\Model\VehicleModel;
use DB;

class NotificationController extends Controller {
	public function vehicle_notification($type) {
		$vehicle = VehicleModel::get();
		return view('notifications.vehicle_notification', compact('type', 'vehicle'));
	}
	public function driver_notification($type) {
		$driver = User::where('user_type', "D")->get();
		return view('notifications.driver_notification', compact('type', 'driver'));

	}
	public function service_reminder($type) {
		$reminder = ServiceReminderModel::get();
		return view('notifications.service_reminder', compact('type', 'reminder'));
	}

	public function index()
    {
        $data = Notification::with('notification_user')
                                    ->whereHas('notification_user', function ($q) {
                                        $q->where('user_type', User::class)
                                            ->where(function ($q) {
                                                $q->where('read', 0)
                                                    ->orWhereNull('read');
                                            })
                                            ->where('user_id', auth()->user()->id);
                                    })
                                    ->when(request('type'), function ($q) {
                                        $q->where('type', request('type'));
                                    })
                                    ->orderBy('created_at', 'desc')
                                    ->paginate(15)
                                    ->appends([
                                        'search' => request('search'),
                                        'sort' => request('sort'),
                                        'order' => request('order'),
                                    ]);

        return view('notifications.index', compact('data'));
    }
}