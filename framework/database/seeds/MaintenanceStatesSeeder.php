<?php

use Illuminate\Database\Seeder;

class MaintenanceStatesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $states = [
            [
                'id' => 1,
                'name' => 'Under Maintenance',
                'slug' => 'under_maintenance'
            ],
            [
                'id' => 2,
                'name' => 'Completed',
                'slug' => 'completed'
            ],
        ];

        DB::table('maintenance_states')->truncate();
        DB::table('maintenance_states')->insert($states);
    }
}
