<?php

use Illuminate\Database\Seeder;

class StockAdjustmentTypeTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $types = [
            [
                'id' => 1,
                'name' => "Adjustment per actual measurement",
            ],
            [
                'id' => 2,
                'name' => "Adjustment for warehouse usage",
            ],
            [
                'id' => 3,
                'name' => "Adjustment for company's car usage",
            ],
            [
                'id' => 4,
                'name' => 'Adjustment for addition for customer',
            ],
            [
                'id' => 5,
                'name' => 'Intake from custom',
            ],
            [
                'id' => 6,
                'name' => 'New stock intake',
            ],
            [
                'id' => 7,
                'name' => 'Stock returned from customer',
            ],
            [
                'id' => 8,
                'name' => 'Sales delivered by private truck',
            ],
        ];

        DB::table('stock_adjustment_types')->truncate();
        DB::table('stock_adjustment_types')->insert($types);
    }
}
