<?php

use Illuminate\Database\Seeder;
use App\Model\Module;
use App\Model\Action;
use App\Model\Permission;
use App\Model\Role;
use App\Model\User;

class UserRolePermissionTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        /**
         *  Module
         */
        Module::truncate();
        Module::insert([
            [
                'sort' => 1,
                'category' => 'Dashboard',
                'slug' => 'dashboard'
            ],
            [
                'sort' => 1,
                'category' => 'Driver Map',
                'slug' => 'driver-map'
            ],
            [
                'sort' => 1,
                'category' => 'User Management',
                'slug' => 'user'
            ],
            [
                'sort' => 1,
                'category' => 'User Management',
                'slug' => 'role'
            ],
            [
                'sort' => 1,
                'category' => 'Customer Management',
                'slug' => 'customer'
            ],
            [
                'sort' => 1,
                'category' => 'Driver Management',
                'slug' => 'driver'
            ],
            [
                'sort' => 1,
                'category' => 'Vehicle Management',
                'slug' => 'vehicle'
            ],
            [
                'sort' => 1,
                'category' => 'Vehicle Management',
                'slug' => 'vehicle-type'
            ],
            [
                'sort' => 1,
                'category' => 'Vehicle Management',
                'slug' => 'driver-log'
            ],
            [
                'sort' => 1,
                'category' => 'Vehicle Management',
                'slug' => 'vehicle-group'
            ],
            [
                'sort' => 1,
                'category' => 'Booking Management',
                'slug' => 'booking'
            ],
            [
                'sort' => 1,
                'category' => 'Booking Management',
                'slug' => 'product'
            ],
            [
                'sort' => 1,
                'category' => 'Delivery Management',
                'slug' => 'prepare-delivery'
            ],
            [
                'sort' => 1,
                'category' => 'Delivery Management',
                'slug' => 'trip-issue'
            ],
            [
                'sort' => 1,
                'category' => 'Location Management',
                'slug' => 'province'
            ],
            [
                'sort' => 1,
                'category' => 'Location Management',
                'slug' => 'station'
            ],
            [
                'sort' => 1,
                'category' => 'Location Management',
                'slug' => 'direction'
            ],
            [
                'sort' => 1,
                'category' => 'Maintenance Management',
                'slug' => 'maintenance'
            ],
            [
                'sort' => 1,
                'category' => 'Maintenance Management',
                'slug' => 'maintenance-type'
            ],
            [
                'sort' => 1,
                'category' => 'Maintenance Management',
                'slug' => 'vehicle-inspection'
            ],
            [
                'sort' => 1,
                'category' => 'Fuel Management',
                'slug' => 'fuel'
            ],
            [
                'sort' => 1,
                'category' => 'Vendor Management',
                'slug' => 'vendor'
            ],
            [
                'sort' => 1,
                'category' => 'Part Management',
                'slug' => 'part'
            ],
            [
                'sort' => 1,
                'category' => 'Part Management',
                'slug' => 'part-category'
            ],
            [
                'sort' => 1,
                'category' => 'Service Management',
                'slug' => 'service'
            ],
            [
                'sort' => 1,
                'category' => 'Service Management',
                'slug' => 'service-item'
            ],
            [
                'sort' => 1,
                'category' => 'Report Management',
                'slug' => 'report'
            ],
            [
                'sort' => 1,
                'category' => 'Tank Management',
                'slug' => 'tank'
            ],
            [
                'sort' => 1,
                'category' => 'Setting Management',
                'slug' => 'setting'
            ]
        ]);

        /**
         *  Action
         */
        Action::truncate();
        Action::insert([
            ['slug' => 'read'],
            ['slug' => 'create'],
            ['slug' => 'update'],
            ['slug' => 'delete'],
            ['slug' => 'active'],
            ['slug' => 'export'],
            ['slug' => 'import'],
            ['slug' => 'confirm'],
            ['slug' => 'approve'],
            ['slug' => 'reject'],
            ['slug' => 'view'],
        ]);

        /**
         *  Permission
         */
        Permission::truncate();
        Module::find(1)->actions()->sync([1]);
        Module::find(2)->actions()->sync([1]);
        Module::find(3)->actions()->sync([1,2,3,4]);
        Module::find(4)->actions()->sync([1,2,3,4]);
        Module::find(5)->actions()->sync([1,2,3,4]);
        Module::find(6)->actions()->sync([1,2,3,4]);
        Module::find(7)->actions()->sync([1,2,3,4]);
        Module::find(8)->actions()->sync([1,2,3,4]);
        Module::find(9)->actions()->sync([1]); // Driver Log
        Module::find(10)->actions()->sync([1,2,3,4]);
        Module::find(11)->actions()->sync([1,2,3,4,8]);
        Module::find(12)->actions()->sync([1,2,3,4]);
        Module::find(13)->actions()->sync([1,2,3,4,8,9]);
        Module::find(14)->actions()->sync([1,2,3,4]);
        Module::find(15)->actions()->sync([1,2,3,4]);
        Module::find(16)->actions()->sync([1,2,3,4]);
        Module::find(17)->actions()->sync([1,2,3,4]);
        Module::find(18)->actions()->sync([1,2,3,4,9,10]);
        Module::find(19)->actions()->sync([1,2,3,4]);
        Module::find(20)->actions()->sync([1,2,3,4,11]);
        Module::find(21)->actions()->sync([1,2,3,4]);
        Module::find(22)->actions()->sync([1,2,3,4]);
        Module::find(23)->actions()->sync([1,2,3,4]);
        Module::find(24)->actions()->sync([1,2,3,4]);
        Module::find(25)->actions()->sync([1,2,3,4]);
        Module::find(26)->actions()->sync([1,2,3,4]);
        Module::find(27)->actions()->sync([11]);
        Module::find(28)->actions()->sync([1,2,3,4]);
        Module::find(29)->actions()->sync([3]);

        /**
         *  Admin Role
         */
        $role = Role::updateOrCreate(['id' => 1], [
            'id' => 1,
            'name' => 'Admin',
            'description' => 'Admin',
            'enable_status' => 1,
        ]);
        $role->permissions()->sync(Permission::all()->pluck('id'));

        /**
         * Admin User
         */
        $user = User::updateOrCreate(['id' => 1], [
            'id' => 1,
            'name' => 'Master Admin',
            'email' => 'master@admin.com',
            'password' => bcrypt('password')
        ]);
        $user->roles()->sync([1]);
    }
}
