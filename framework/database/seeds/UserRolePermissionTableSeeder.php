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
                'sort' => 10,
                'category' => 'Driver Map',
                'slug' => 'driver-map'
            ],
            [
                'sort' => 20,
                'category' => 'User Management',
                'slug' => 'user'
            ],
            [
                'sort' => 30,
                'category' => 'User Management',
                'slug' => 'role'
            ],
            [
                'sort' => 40,
                'category' => 'Customer Management',
                'slug' => 'customer'
            ],
            [
                'sort' => 50,
                'category' => 'Driver Management',
                'slug' => 'driver'
            ],
            [
                'sort' => 60,
                'category' => 'Vehicle Management',
                'slug' => 'vehicle'
            ],
            [
                'sort' => 70,
                'category' => 'Vehicle Management',
                'slug' => 'vehicle-type'
            ],
            [
                'sort' => 80,
                'category' => 'Vehicle Management',
                'slug' => 'driver-log'
            ],
            [
                'sort' => 90,
                'category' => 'Vehicle Management',
                'slug' => 'vehicle-group'
            ],
            [
                'sort' => 100,
                'category' => 'Booking Management',
                'slug' => 'booking'
            ],
            [
                'sort' => 110,
                'category' => 'Booking Management',
                'slug' => 'product'
            ],
            [
                'sort' => 120,
                'category' => 'Delivery Management',
                'slug' => 'prepare-delivery'
            ],
            [
                'sort' => 130,
                'category' => 'Delivery Management',
                'slug' => 'trip-issue'
            ],
            [
                'sort' => 140,
                'category' => 'Location Management',
                'slug' => 'province'
            ],
            [
                'sort' => 150,
                'category' => 'Location Management',
                'slug' => 'station'
            ],
            [
                'sort' => 160,
                'category' => 'Location Management',
                'slug' => 'direction'
            ],
            [
                'sort' => 170,
                'category' => 'Maintenance Management',
                'slug' => 'maintenance'
            ],
            [
                'sort' => 180,
                'category' => 'Maintenance Management',
                'slug' => 'maintenance-type'
            ],
            [
                'sort' => 190,
                'category' => 'Maintenance Management',
                'slug' => 'vehicle-inspection'
            ],
            [
                'sort' => 200,
                'category' => 'Fuel Management',
                'slug' => 'fuel'
            ],
            [
                'sort' => 210,
                'category' => 'Vendor Management',
                'slug' => 'vendor'
            ],
            [
                'sort' => 220,
                'category' => 'Part Management',
                'slug' => 'part'
            ],
            [
                'sort' => 230,
                'category' => 'Part Management',
                'slug' => 'part-category'
            ],
            [
                'sort' => 240,
                'category' => 'Service Management',
                'slug' => 'service'
            ],
            [
                'sort' => 250,
                'category' => 'Service Management',
                'slug' => 'service-item'
            ],
            [
                'sort' => 260,
                'category' => 'Report Management',
                'slug' => 'report'
            ],
            [
                'sort' => 270,
                'category' => 'Tank Management',
                'slug' => 'tank'
            ],
            [
                'sort' => 280,
                'category' => 'Setting Management',
                'slug' => 'setting'
            ],
            [
                'sort' => 191,
                'category' => 'Inspection Question Management',
                'slug' => 'inspection-question'
            ],
            [
                'sort' => 192,
                'category' => 'Inspection Question Management',
                'slug' => 'inspection-question-group'
            ],
            [
                'sort' => 193,
                'category' => 'Daily Inspection Management',
                'slug' => 'daily-inspection'
            ],
            [
                'sort' => 194,
                'category' => 'Daily Inspection Management',
                'slug' => 'daily-inspection-question'
            ],
            [
                'sort' => 111,
                'category' => 'Product Management',
                'slug' => 'product-inventory'
            ],
            [
                'sort' => 121,
                'category' => 'Issue Management',
                'slug' => 'issue'
            ],
            [
                'sort' => 122,
                'category' => 'Feedback Management',
                'slug' => 'feedback'
            ],
            [
                'sort' => 1000,
                'category' => 'Notification Management',
                'slug' => 'notification'
            ],
            [
                'sort' => 112,
                'category' => 'Product Management',
                'slug' => 'product-stock-qty-status'
            ],
            [
                'sort' => 91,
                'category' => 'Vehicle Management',
                'slug' => 'vehicles-&-compartments-availability-status'
            ],
        ]);

        /**
         *  Action
         */
        Action::truncate();
        Action::insert([
            ['slug' => 'read'],//1
            ['slug' => 'create'],//2
            ['slug' => 'update'],//3
            ['slug' => 'delete'],//4
            ['slug' => 'active'],//5
            ['slug' => 'export'],//6
            ['slug' => 'import'],//7
            ['slug' => 'confirm'],//8
            ['slug' => 'approve'],//9
            ['slug' => 'reject'],//10
            ['slug' => 'view'],//11
            ['slug' => 'checked'],//12
            ['slug' => 'reserve'],//13
            ['slug' => 'cancel'],//14
            ['slug' => 'booking'],//15
            ['slug' => 'delivery'],//16
            ['slug' => 'order'],//17
            ['slug' => 'inspection'],//18
            ['slug' => 'maintenance'],//19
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
        Module::find(11)->actions()->sync([1,2,3,14,9,8]);// Booking
        Module::find(12)->actions()->sync([1,2,3,4]);
        Module::find(13)->actions()->sync([1,2,3,14,8,9]);//Prepare Delivery
        Module::find(14)->actions()->sync([1,2,3,4]);
        Module::find(15)->actions()->sync([1,2,3,4]);
        Module::find(16)->actions()->sync([1,2,3,4]);
        Module::find(17)->actions()->sync([1,2,3,4]);
        Module::find(18)->actions()->sync([1,2,3,4,9,10]);
        Module::find(19)->actions()->sync([1,2,3,4]);
        Module::find(20)->actions()->sync([1,2,3,4,12,9]);//vehicle-inspection
        Module::find(21)->actions()->sync([1,2,3,4]);
        Module::find(22)->actions()->sync([1,2,3,4]);
        Module::find(23)->actions()->sync([1,2,3,4]);
        Module::find(24)->actions()->sync([1,2,3,4]);
        Module::find(25)->actions()->sync([1,2,3,4]);
        Module::find(26)->actions()->sync([1,2,3,4]);
        Module::find(27)->actions()->sync([11]);
        Module::find(28)->actions()->sync([1,2,3,4]);
        Module::find(29)->actions()->sync([3]);
        Module::find(30)->actions()->sync([1,2,3,4]);//inspection question
        Module::find(31)->actions()->sync([1,2,3,4]);//inspection question group
        Module::find(32)->actions()->sync([1,2,3,4,12,9]);//daily inspection
        Module::find(33)->actions()->sync([1,2,3,4]);//daily inspection question
        Module::find(34)->actions()->sync([1,2,4,8,10,13]);//daily inspection question
        Module::find(35)->actions()->sync([1,2]);//issue
        Module::find(36)->actions()->sync([1,2]);//feedback
        Module::find(37)->actions()->sync([15,16,17,18,19]);//notification
        Module::find(38)->actions()->sync([1]);//product-stock-qty-status
        Module::find(39)->actions()->sync([1]);//vehicles-&-compartments-availability-statu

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
