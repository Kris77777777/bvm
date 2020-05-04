<?php

use Illuminate\Database\Seeder;

class InspectionQuestionTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        \App\Model\InspectionQuestionGroup::truncate();
        \App\Model\InspectionQuestionGroup::insert([
            [
                'name' => 'The preparework section',
                'sort' => 1,
            ],
            [
                'name' => 'Machine section',
                'sort' => 2,
            ],
            [
                'name' => 'Under part of truck',
                'sort' => 3,
            ]
        ]);

        \App\Model\InspectionQuestion::truncate();
        \App\Model\InspectionQuestion::insert([
            [
                'name' => 'Road System',
                'sort' => 1,
                'group_id' => 1,
            ],
            [
                'name' => 'Card',
                'sort' => 2,
                'group_id' => 1,
            ],
            [
                'name' => 'Business Clearing(Expiration Date)',
                'sort' => 3,
                'group_id' => 1,
            ],
            [
                'name' => 'Import System',
                'sort' => 4,
                'group_id' => 1,
            ],
            [
                'name' => 'Shipping Permit (customer card)',
                'sort' => 5,
                'group_id' => 1,
            ],
            [
                'name' => 'Water tank',
                'sort' => 1,
                'group_id' => 2,
            ],
            [
                'name' => 'Engine oil',
                'sort' => 2,
                'group_id' => 2,
            ],
            [
                'name' => 'Fuel pump system',
                'sort' => 3,
                'group_id' => 2,
            ],
            [
                'name' => 'Engine oil drainage system',
                'sort' => 4,
                'group_id' => 2,
            ],
            [
                'name' => 'Engine air duct system',
                'sort' => 5,
                'group_id' => 2,
            ],
            [
                'name' => 'Dynamo',
                'sort' => 6,
                'group_id' => 2,
            ],
            [
                'name' => 'Sewing, Marriages',
                'sort' => 7,
                'group_id' => 2,
            ],
            [
                'name' => 'The burner had problems',
                'sort' => 8,
                'group_id' => 2,
            ],
            [
                'name' => 'Air',
                'sort' => 9,
                'group_id' => 2,
            ],
            [
                'name' => 'Gearbox',
                'sort' => 10,
                'group_id' => 2,
            ],
            [
                'name' => 'Tire',
                'sort' => 1,
                'group_id' => 3,
            ]
        ]);
    }
}
