<?php

use Illuminate\Database\Seeder;

class MainRoadsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $roads = [
            [
                'id' => 1,
                'name' => 'Nation Road 1'
            ],
            [
                'id' => 2,
                'name' => 'Nation Road 2'
            ],
            [
                'id' => 3,
                'name' => 'Nation Road 3'
            ],
            [
                'id' => 4,
                'name' => 'Nation Road 4'
            ],
            [
                'id' => 5,
                'name' => 'Nation Road 5'
            ],
            [
                'id' => 6,
                'name' => 'Nation Road 6'
            ],
            [
                'id' => 7,
                'name' => 'Nation Road 7'
            ],
            [
                'id' => 8,
                'name' => 'Nation Road 8'
            ],
        ];

        DB::table('main_routes')->truncate();
        DB::table('main_routes')->insert($roads);
    }
}
