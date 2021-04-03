<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CustomerCategoryTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $data = [
            [
                'id' => 1,
                'name' => 'Wholesaler'
            ],
            [
                'id' => 2,
                'name' => 'Dealer'
            ],
            [
                'id' => 3,
                'name' => 'Client'
            ],
        ];

        DB::table('customer_categories')->truncate();
        DB::table('customer_categories')->insert($data);
    }
}
