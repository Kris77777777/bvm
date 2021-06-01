<?php

use Illuminate\Database\Seeder;

class PremiseTypeTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $premise_types = [
            [
                'id' => 1,
                'name' => 'Garment Factory'
            ],
            [
                'id' => 2,
                'name' => 'Land Filling Site'
            ],
            [
                'id' => 3,
                'name' => 'Real Estate Development Project'
            ],
            [
                'id' => 4,
                'name' => 'Military Base'
            ],
            [
                'id' => 5,
                'name' => 'Transportation Company'
            ],
            [
                'id' => 6,
                'name' => 'Sand Dredging Site'
            ],
            [
                'id' => 7,
                'name' => 'Rice Mill'
            ],
            [
                'id' => 8,
                'name' => 'Food Production Factory'
            ],
            [
                'id' => 9,
                'name' => 'Road Construction Site'
            ],
            [
                'id' => 10,
                'name' => 'Bus Company'
            ],
        ];

        DB::table('premise_types')->truncate();
        DB::table('premise_types')->insert($premise_types);
    }
}
