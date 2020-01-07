<?php

use Illuminate\Database\Seeder;

use App\Model\Permission;

class PermissionTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Permission::truncate();

        Permission::insert([
            [
                'id' => 1,
                'name' => 'users',
                'slug' => 'users'
            ],
            [
                'id' => 2,
                'name' => 'feedback',
                'slug' => 'feedback'
            ],
            [
                'id' => 3,
                'name' => 'products',
                'slug' => 'products'
            ],
            [
                'id' => 4,
                'name' => 'issue',
                'slug' => 'issue'
            ],
            [
                'id' => 5,
                'name' => 'vehicle',
                'slug' => 'vehicle'
            ],
            [
                'id' => 6,
                'name' => 'report',
                'slug' => 'report'
            ],
            [
                'id' => 7,
                'name' => 'booking',
                'slug' => 'booking'
            ],
            [
                'id' => 8,
                'name' => 'truck',
                'slug' => 'truck'
            ]
        ]);
    }
}
