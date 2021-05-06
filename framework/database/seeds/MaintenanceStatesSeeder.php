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
                'name' => 'Pending',
                'slug' => 'pending'
            ],
            [
                'id' => 2,
                'name' => 'Approved',
                'slug' => 'approved'
            ],
            [
                'id' => 3,
                'name' => 'Procure',
                'slug' => 'procure'
            ],
            [
                'id' => 4,
                'name' => 'Completed',
                'slug' => 'completed'
            ],
        ];

        DB::table('maintenance_states')->truncate();
        DB::table('maintenance_states')->insert($states);
    }
}
