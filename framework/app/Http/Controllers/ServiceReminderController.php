<?php

namespace App\Http\Controllers;
use App\Http\Requests\ServiceReminder;
use App\Model\ServiceItemsModel;
use App\Model\ServiceReminderModel;
// use App\Model\Technician;
use App\Model\User;
use App\Model\VehicleModel;
use Illuminate\Http\Request;

class ServiceReminderController extends Controller {

	public function index() {
//		$data['service_reminder'] = ServiceReminderModel::get();
//		dd($data['service_reminder']);

        $only_columns = ['vehicle'];

        $order = in_array(request('order'), $only_columns) ? request('order') : 'created_at';

        $data =ServiceReminderModel::when(filled(request('search')), function ($q) {

            $q->whereHas('vehicle', function ($query) {

                $query->where('license_plate', 'LIKE', '%' . request()->get('search') . '%');

            });
        })->orderBy($order ?? created_at, request('sort') ?? 'desc')

            ->paginate(request('limit') ?? 15)
            ->appends([
                'search' => request('search'),
                'sort' => request('sort'),
                'order' => request('order'),
            ]);

		return view('service_reminder.index', compact('data'));
	}

	public function create() {
		$data['services'] = ServiceItemsModel::get();
		// $data['technician'] = Technician::get();
		$data['vehicles'] = VehicleModel::whereIn_service("1")->get();
		return view('service_reminder.create', $data);
	}

	public function store(ServiceReminder $request) {
		$users = User::where('user_type', 'S')->get();
		foreach ($request->get('chk') as $item) {

			$history = ServiceReminderModel::whereVehicleId($request->get('vehicle_id'))->where('service_id', $item)->orderBy('id', 'desc')->first();
			if ($history == null) {
				$last_date = "N/D";
				$last_meter = "0";
			} else {
				$interval = substr($history->services->overdue_unit, 0, -3);
				$int = $history->services->overdue_time . $interval;
				$date = date('Y-m-d', strtotime($int, strtotime(date('Y-m-d'))));
				$last_date = $date;
				if ($history->last_meter == 0) {
					$total = $history->vehicle->int_mileage;
				} else {
					$total = $history->last_meter;
				}
				$last_meter = $total + $history->services->overdue_meter;
			}
			$reminder = new ServiceReminderModel();
			$reminder->vehicle_id = $request->get('vehicle_id');
			// $reminder->tech_id = $request->get('tech_id');
			$reminder->service_id = $item;
			$reminder->last_date = $last_date;
			$reminder->last_meter = $last_meter;
			$reminder->save();

		}

		return redirect()->route('service-reminder.index');
	}

	public function destroy(Request $request) {
		ServiceReminderModel::find($request->get('id'))->delete();
		return redirect()->route('service-reminder.index');
	}

}