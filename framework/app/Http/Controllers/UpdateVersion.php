<?php

namespace App\Http\Controllers;
use App\Helpers\InstalledFileManager;
use App\Model\ApiSettings;
use App\Model\EmailContent;
use App\Model\FareSettings;
use App\Model\Hyvikk;
use App\Model\Settings;
use App\Model\User;
use App\Model\VehicleModel;
use App\Model\VehicleTypeModel;
use DB;
use File;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schema;

class UpdateVersion extends Controller {
	public function upgrade3(InstalledFileManager $fileManager) {
		Artisan::call('migrate');
		$this->api_change();
		$fare_change = FareSettings::where('key_name', 'base_fare')->first();
		if ($fare_change != null) {
			$this->vehicle_types();
		}
		$fileManager->update();
		return view('laravel_web_installer.finished');
	}

	public function upgrade(InstalledFileManager $fileManager) {

		if (file_exists(base_path('resources/lang/de'))) {
			File::deleteDirectory(base_path('resources/lang/de'));
		}
		if (file_exists(base_path('resources/lang/en'))) {
			File::deleteDirectory(base_path('resources/lang/en'));
		}
		if (file_exists(base_path('resources/lang/es'))) {
			File::deleteDirectory(base_path('resources/lang/es'));
		}
		if (file_exists(base_path('resources/lang/fr'))) {
			File::deleteDirectory(base_path('resources/lang/fr'));
		}
		if (file_exists(base_path('resources/lang/pt'))) {
			File::deleteDirectory(base_path('resources/lang/pt'));
		}

		Artisan::call('migrate');
		$this->move_logo();
		$this->add_columns();
		$this->users_meta();
		$this->store_insurance();
		$this->purchase_info();
		$this->assign_drivers();
		$this->vehicle_types();
		$fileManager->update();
		return view('laravel_web_installer.finished');
	}

	public function move_logo() {
		$oldPath = "public/" . Hyvikk::get('icon_img');
		$newPath = 'files/' . Hyvikk::get('icon_img');
		if (file_exists("public/" . Hyvikk::get('icon_img'))) {
			\File::copy($oldPath, $newPath);
		}

		$oldPath1 = "public/" . Hyvikk::get('logo_img');
		$newPath1 = 'files/' . Hyvikk::get('logo_img');
		if (file_exists("public/" . Hyvikk::get('logo_img'))) {
			\File::copy($oldPath1, $newPath1);
		}
	}

	public function add_columns() {
		if (!Schema::hasColumn('bookings', 'payment')) {
			Schema::table('bookings', function ($table) {
				$table->integer('payment')->default(0);
			});
		}

		if (!Schema::hasColumn('income', 'income_id')) {
			Schema::table('income', function ($table) {
				$table->integer('income_id')->nullable();
			});
		}

		if (!Schema::hasColumn('vendors', 'udf')) {
			Schema::table('vendors', function ($table) {
				$table->text('udf')->nullable();
			});
		}

		if (!Schema::hasColumn('expense', 'exp_id')) {
			Schema::table('expense', function ($table) {
				$table->integer('exp_id')->nullable();
			});
		}
		if (!Schema::hasColumn('vehicles', 'type_id')) {
			Schema::table('vehicles', function ($table) {
				$table->integer('type_id')->nullable();
			});
		}
		if (!Schema::hasColumn('expense', 'type')) {
			Schema::table('expense', function ($table) {
				$table->string('type', 10)->default("e");
			});
		}

		if (!Schema::hasColumn('expense', 'vendor_id')) {
			Schema::table('expense', function ($table) {
				$table->integer('vendor_id')->nullable();
			});
		}

		if (!Schema::hasColumn('work_orders', 'price')) {
			Schema::table('work_orders', function ($table) {
				$table->double('price', 8, 2)->default(0);
			});
		}

		if (!Schema::hasColumn('bookings_meta', 'booking_id')) {
			Schema::table('bookings_meta', function ($table) {
				$table->renameColumn('bookings_id', 'booking_id');
			});
		}

		Settings::where('name', 'language')->update(['value' => 'English-en']);
		ApiSettings::create(['key_name' => 'max_trip', 'key_value' => '1']);
		ApiSettings::create(['key_name' => 'api_key', 'key_value' => '']);
		ApiSettings::create(['key_name' => 'db_url', 'key_value' => '']);
		ApiSettings::create(['key_name' => 'db_secret', 'key_value' => '']);
		ApiSettings::create(['key_name' => 'server_key', 'key_value' => '']);

		DB::table('email_content')->truncate();
		EmailContent::create(['key' => 'insurance', 'value' => 'vehicle insurance email content']);
		EmailContent::create(['key' => 'vehicle_licence', 'value' => 'vehicle licence email content']);
		EmailContent::create(['key' => 'driving_licence', 'value' => 'driving licence email content']);
		EmailContent::create(['key' => 'registration', 'value' => 'vehicle registration email content']);
		EmailContent::create(['key' => 'service_reminder', 'value' => 'service reminder email content']);
		EmailContent::create(['key' => 'users', 'value' => '']);
		EmailContent::create(['key' => 'options', 'value' => '']);

	}

	public function users_meta() {
		$users = User::get();
		$modules = array(0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 12, 13);
		foreach ($users as $u) {

			if ($u->user_type == "C" || $u->user_type == "D") {
				$u->setMeta(["language" => "English-en"]);
			}
			$u->setMeta(["language" => "English-en", "module" => serialize($modules)]);

			$u->save();

		}
	}

	public function store_insurance() {
		$ins = DB::table('insurance')->get();
		if ($ins->toArray() != null) {
			foreach ($ins as $i) {
				$v = VehicleModel::find($i->vehicle_id);
				$v->setMeta(['ins_number' => $i->ins_number,
					'ins_exp_date' => $i->ins_exp_date,
					'documents' => $i->documents]);
				$v->save();
			}
		}
	}

	public function purchase_info() {
		$acq = DB::table('acquisition')->groupBy('vehicle_id')->get(['vehicle_id']);
		if ($acq->toArray() != null) {
			foreach ($acq as $key) {
				$vehicles[] = $key->vehicle_id;
			}

			foreach ($vehicles as $vehicle) {
				$data = VehicleModel::find($vehicle);
				$purchase_info = array();
				foreach ($data->acq as $key) {

					$purchase_info[] = ['exp_name' => $key->exp_name, 'exp_amount' => $key->exp_amount];

				}

				$data->setMeta(['purchase_info' => serialize($purchase_info)]);
				$data->save();

			}
		}

	}

	public function assign_drivers() {
		$vehicles = VehicleModel::get();
		foreach ($vehicles as $v) {
			if ($v->driver_id != null) {
				$v->setMeta(['driver_id' => $v->driver_id]);
				$v->save();
			}
		}
		if (Schema::hasColumn('vehicles', 'driver_id')) {
			Schema::table('vehicles', function ($table) {
				$table->dropColumn('driver_id');
			});
		}

	}

	public function vehicle_types() {
		VehicleTypeModel::updateOrCreate(['vehicletype' => 'Hatchback'], ['vehicletype' => 'Hatchback',
			'displayname' => 'Hatchback',
			'isenable' => 1,
			'seats' => 4]);
		VehicleTypeModel::updateOrCreate(['vehicletype' => 'Sedan'], ['vehicletype' => 'Sedan', 'displayname' => 'Sedan', 'isenable' => 1,
			'seats' => 4]);
		VehicleTypeModel::updateOrCreate(['vehicletype' => 'Mini van'], ['vehicletype' => 'Mini van', 'displayname' => 'Mini van', 'isenable' => 1,
			'seats' => 7]);
		VehicleTypeModel::updateOrCreate(['vehicletype' => 'Saloon'], ['vehicletype' => 'Saloon', 'displayname' => 'Saloon', 'isenable' => 1,
			'seats' => 4]);
		VehicleTypeModel::updateOrCreate(['vehicletype' => 'SUV'], ['vehicletype' => 'SUV', 'displayname' => 'SUV', 'isenable' => 1,
			'seats' => 4]);
		VehicleTypeModel::updateOrCreate(['vehicletype' => 'Bus'], ['vehicletype' => 'Bus', 'displayname' => 'Bus', 'isenable' => 1,
			'seats' => 40]);
		VehicleTypeModel::updateOrCreate(['vehicletype' => 'Truck'], ['vehicletype' => 'Truck', 'displayname' => 'Truck', 'isenable' => 1,
			'seats' => 3]);

		$vehicles = VehicleModel::get();
		foreach ($vehicles as $key) {
			$type[] = $key->type;
		}
		$get_types = array_unique($type);

		$vehicle_types = VehicleTypeModel::get();
		foreach ($vehicle_types as $key) {
			$all_types[] = $key->vehicletype;

			FareSettings::updateOrCreate(['key_name' => strtolower(str_replace(" ", "", $key->vehicletype)) . '_base_fare', 'key_value' => Hyvikk::fare('base_fare'), 'type_id' => $key->id]);
			FareSettings::updateOrCreate(['key_name' => strtolower(str_replace(" ", "", $key->vehicletype)) . '_base_km', 'key_value' => Hyvikk::fare('base_km'), 'type_id' => $key->id]);
			FareSettings::updateOrCreate(['key_name' => strtolower(str_replace(" ", "", $key->vehicletype)) . '_base_time', 'key_value' => Hyvikk::fare('base_time'), 'type_id' => $key->id]);
			FareSettings::updateOrCreate(['key_name' => strtolower(str_replace(" ", "", $key->vehicletype)) . '_std_fare', 'key_value' => Hyvikk::fare('std_fare'), 'type_id' => $key->id]);
			FareSettings::updateOrCreate(['key_name' => strtolower(str_replace(" ", "", $key->vehicletype)) . '_weekend_base_fare', 'key_value' => Hyvikk::fare('weekend_base_fare'), 'type_id' => $key->id]);
			FareSettings::updateOrCreate(['key_name' => strtolower(str_replace(" ", "", $key->vehicletype)) . '_weekend_base_km', 'key_value' => Hyvikk::fare('weekend_base_km'), 'type_id' => $key->id]);
			FareSettings::updateOrCreate(['key_name' => strtolower(str_replace(" ", "", $key->vehicletype)) . '_weekend_wait_time', 'key_value' => Hyvikk::fare('weekend_wait_time'), 'type_id' => $key->id]);
			FareSettings::updateOrCreate(['key_name' => strtolower(str_replace(" ", "", $key->vehicletype)) . '_weekend_std_fare', 'key_value' => Hyvikk::fare('weekend_std_fare'), 'type_id' => $key->id]);
			FareSettings::updateOrCreate(['key_name' => strtolower(str_replace(" ", "", $key->vehicletype)) . '_night_base_fare', 'key_value' => Hyvikk::fare('night_base_fare'), 'type_id' => $key->id]);
			FareSettings::updateOrCreate(['key_name' => strtolower(str_replace(" ", "", $key->vehicletype)) . '_night_base_km', 'key_value' => Hyvikk::fare('night_base_km'), 'type_id' => $key->id]);
			FareSettings::updateOrCreate(['key_name' => strtolower(str_replace(" ", "", $key->vehicletype)) . '_night_wait_time', 'key_value' => Hyvikk::fare('night_wait_time'), 'type_id' => $key->id]);
			FareSettings::updateOrCreate(['key_name' => strtolower(str_replace(" ", "", $key->vehicletype)) . '_night_std_fare', 'key_value' => Hyvikk::fare('night_std_fare'), 'type_id' => $key->id]);

		}
		foreach ($get_types as $key) {
			if (!in_array($key, $all_types)) {
				$new = VehicleTypeModel::updateOrCreate(['vehicletype' => $key], ['vehicletype' => $key, 'displayname' => $key, 'isenable' => 1,
					'seats' => 4]);

				FareSettings::create(['key_name' => strtolower(str_replace(" ", "", $key)) . '_base_fare', 'key_value' => '500', 'type_id' => $new->id]);
				FareSettings::create(['key_name' => strtolower(str_replace(" ", "", $key)) . '_base_km', 'key_value' => '10', 'type_id' => $new->id]);
				FareSettings::create(['key_name' => strtolower(str_replace(" ", "", $key)) . '_base_time', 'key_value' => '2', 'type_id' => $new->id]);
				FareSettings::create(['key_name' => strtolower(str_replace(" ", "", $key)) . '_std_fare', 'key_value' => '20', 'type_id' => $new->id]);
				FareSettings::create(['key_name' => strtolower(str_replace(" ", "", $key)) . '_weekend_base_fare', 'key_value' => '500', 'type_id' => $new->id]);
				FareSettings::create(['key_name' => strtolower(str_replace(" ", "", $key)) . '_weekend_base_km', 'key_value' => '10', 'type_id' => $new->id]);
				FareSettings::create(['key_name' => strtolower(str_replace(" ", "", $key)) . '_weekend_wait_time', 'key_value' => '2', 'type_id' => $new->id]);
				FareSettings::create(['key_name' => strtolower(str_replace(" ", "", $key)) . '_weekend_std_fare', 'key_value' => '20', 'type_id' => $new->id]);
				FareSettings::create(['key_name' => strtolower(str_replace(" ", "", $key)) . '_night_base_fare', 'key_value' => '500', 'type_id' => $new->id]);
				FareSettings::create(['key_name' => strtolower(str_replace(" ", "", $key)) . '_night_base_km', 'key_value' => '10', 'type_id' => $new->id]);
				FareSettings::create(['key_name' => strtolower(str_replace(" ", "", $key)) . '_night_wait_time', 'key_value' => '2', 'type_id' => $new->id]);
				FareSettings::create(['key_name' => strtolower(str_replace(" ", "", $key)) . '_night_std_fare', 'key_value' => '20', 'type_id' => $new->id]);

			}
		}

		foreach ($vehicles as $vehicle) {
			$vehicle_type = VehicleTypeModel::where('vehicletype', $vehicle->type)->first();
			$vehicle->type_id = $vehicle_type->id;
			$vehicle->save();
		}
	}

	public function api_change() {
		ApiSettings::updateOrCreate(['key_name' => 'google_api', 'key_value' => '1']);
		EmailContent::updateOrCreate(['key' => 'email', 'value' => 0]);
	}
}