<?php

use Illuminate\Database\Seeder;

use App\Model\Module;

class ModuleActionTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $modules = [
            [
                'id' => 1,
                'name' => 'Dashboard',
                'category' => 'Dashboard',
                'slug' => 'dashboard',
            ],
            [
                'id' => 2,
                'name' => 'User',
                'category' => 'User Management',
                'slug' => 'user',
            ],
            [
                'id' => 3,
                'name' => 'Driver',
                'category' => 'User Management',
                'slug' => 'driver',
            ],
            [
                'id' => 4,
                'name' => 'Customer',
                'category' => 'User Management',
                'slug' => 'customer',
            ]
        ];

        DB::table('modules')->delete();
        DB::table('modules')->insert($modules);

        $actions = [
            [
                'id' => 1,
                'name' => 'View',
                'slug' => 'view',
            ],
            [
                'id' => 2,
                'name' => 'Create',
                'slug' => 'create',
            ],
            [
                'id' => 3,
                'name' => 'Update',
                'slug' => 'update',
            ],
            [
                'id' => 4,
                'name' => 'Delete',
                'slug' => 'delete',
            ],
            [
                'id' => 5,
                'name' => 'Active',
                'slug' => 'active',
            ],
            [
                'id' => 6,
                'name' => 'Approve',
                'slug' => 'approve',
            ],
            [
                'id' => 7,
                'name' => 'Export',
                'slug' => 'export',
            ],
            [
                'id' => 8,
                'name' => 'Import',
                'slug' => 'import',
            ]
        ];

        DB::table('actions')->delete();
        DB::table('actions')->insert($actions);

        Module::find(1)->actions()->sync([1]);
        Module::find(2)->actions()->sync([1, 2, 3, 4]);
        Module::find(3)->actions()->sync([1, 2, 3, 4]);
        Module::find(4)->actions()->sync([1, 2, 3, 4]);
    }
}
