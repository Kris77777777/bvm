<?php
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder {

	public function run() {
		// $this->call(DefaultAdmin::class);
		$this->call(SampleCategories::class);
		$this->call(SettingSeed::class);
		$this->call(UserRolePermissionTableSeeder::class);
		$this->call(MainRoadsSeeder::class);
		$this->call(CustomerCategoryTableSeeder::class);
		$this->call(MaintenanceStatesSeeder::class);
		$this->call(PremiseTypeTableSeeder::class);
		$this->call(StockAdjustmentTypeTableSeeder::class);
	}
}
