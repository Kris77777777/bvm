<?php

namespace App\Console\Commands;
use App\Core\NotificationLib;
use App\Model\Driver;
use App\Model\ServiceReminderModel;
use App\Model\User;
use App\Model\VehicleModel;
use Carbon\Carbon;
use Illuminate\Console\Command;

class NotificationsCommand extends Command {

	protected $signature = 'notification:generate';

	protected $description = 'Generate notifications';

	public function __construct() {
		parent::__construct();
	}

	public function handle() {
		$this->service_reminder();
		$this->driver_notify();
		$this->vehicle_notify();
	}

	private function driver_notify() {
		$user_ids = User::where('user_type', 'S')->get()->pluck('id');
		$d = Driver::get();

		foreach ($d as $data) {
			$lic_date = $data->getMeta('exp_date');
			$to = Carbon::now();
			$from = Carbon::createFromFormat('Y-m-d', $lic_date);
			$diff_in_days = $to->diffInDays($from);

			if ($diff_in_days <= 20) {
			    $notification_data = [
			        'title' => 'Renew Driver Licence',
			        'message' => 'Your Driving licence expire on ' . $lic_date,
                    'date' => $lic_date
                ];

			    NotificationLib::createAndSend('user', $user_ids, $notification_data, 'renew_driver_licence', $data->id);
			}
		}
	}

	private function vehicle_notify() {
        $user_ids = User::where('user_type', 'S')->get()->pluck('id');

		$d = VehicleModel::get();
		foreach ($d as $data) {
			$reg_date = $data->reg_exp_date;
            $to = Carbon::now();
			$from = Carbon::createFromFormat('Y-m-d', $reg_date);
			$diff_in_days = $to->diffInDays($from);
			if ($diff_in_days <= 20) {
                $notification_data = [
                    'title' => 'Renew Vehicle Register',
                    'message' => 'Your vehicle registration certificate expire on ' . $reg_date,
                    'date' => $reg_date
                ];

                NotificationLib::createAndSend('user', $user_ids, $notification_data, 'renew_vehicle_register', $data->id);
			}

            $lic_date = $data->lic_exp_date;
            $to = Carbon::now();
            $from = Carbon::createFromFormat('Y-m-d', $lic_date);
            $diff_in_days = $to->diffInDays($from);
            if ($diff_in_days <= 20) {
                $notification_data = [
                    'title' => 'Renew Vehicle Licence',
                    'message' => 'Your vehicle licence expire on ' . $lic_date,
                    'date' => $lic_date
                ];

                NotificationLib::createAndSend('user', $user_ids, $notification_data, 'renew_vehicle_licence', $data->id);
            }

            if ($data->getMeta('ins_exp_date') != null) {
                $ins_date = $data->getMeta('ins_exp_date');
                $to = Carbon::now();
                $from = Carbon::createFromFormat('Y-m-d', $ins_date);
                $diff_in_days = $to->diffInDays($from);
                if ($diff_in_days <= 20) {
                    $notification_data = [
                        'title' => 'Renew Vehicle Insurance',
                        'message' => 'Your vehicle insurance certificate expire on ' . $ins_date,
                        'date' => $ins_date
                    ];

                    NotificationLib::createAndSend('user', $user_ids, $notification_data, 'renew_vehicle_insurance', $data->id);
                }
            }
        }
	}

	private function service_reminder() {
		$user_ids = User::where('user_type', 'S')->get()->pluck('id');
		$d = ServiceReminderModel::get();
		foreach ($d as $data) {
			$interval = substr($data->services->overdue_unit, 0, -3);
			$int = $data->services->overdue_time . $interval;
			$date = date('Y-m-d', strtotime($int, strtotime(date('Y-m-d'))));

			$to = Carbon::now();
			$from = Carbon::createFromFormat('Y-m-d', $date);
			$diff_in_days = $to->diffInDays($from);

			$duesoon = substr($data->services->duesoon_unit, 0, -3);
			$int1 = $data->services->duesoon_time . $duesoon;
			$date1 = date('Y-m-d', strtotime($int1, strtotime(date('Y-m-d'))));

			$from1 = Carbon::createFromFormat('Y-m-d', $date1);
			$condition = $to->diffInDays($from1);
			if ($data->services->duesoon_time = null) {
				$condition = 20;
			}
			if ($diff_in_days <= $condition) {
                $notification_data = [
                    'title' => 'Service Reminder',
                    'message' => $data->services->description,
                    'date' => $date
                ];

                NotificationLib::createAndSend('user', $user_ids, $notification_data, 'service_reminder', $data->id);
			}
		}
	}
}
