<?php

use Illuminate\Database\Seeder;
use App\Model\Module;
use App\Model\Action;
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
        /**
         *  Module
         */
        Module::truncate();
        Module::insert([
            [
                'sort' => 1, //1
                'category' => 'Dashboard',
                'slug' => 'dashboard',
                'enable_status' => 1,
            ],
            [
                'sort' => 10, //2
                'category' => 'Driver Map',
                'slug' => 'driver-map',
                'enable_status' => 1,
            ],
            [
                'sort' => 20, //3
                'category' => 'User Management',
                'slug' => 'user',
                'enable_status' => 1,
            ],
            [
                'sort' => 30, //4
                'category' => 'User Management',
                'slug' => 'role',
                'enable_status' => 1,
            ],
            [
                'sort' => 40, //5
                'category' => 'Customer Management',
                'slug' => 'customer',
                'enable_status' => 1,
            ],
            [
                'sort' => 50, //6
                'category' => 'Driver Management',
                'slug' => 'driver',
                'enable_status' => 1,
            ],
            [
                'sort' => 60, //7
                'category' => 'Vehicle Management',
                'slug' => 'vehicle',
                'enable_status' => 1,
            ],
            [
                'sort' => 70, //8
                'category' => 'Vehicle Management',
                'slug' => 'vehicle-type',
                'enable_status' => 1,
            ],
            [
                'sort' => 80, //9
                'category' => 'Vehicle Management',
                'slug' => 'driver-log',
                'enable_status' => 1,
            ],
            [
                'sort' => 90, //10
                'category' => 'Vehicle Management',
                'slug' => 'vehicle-group',
                'enable_status' => 1,
            ],
            [
                'sort' => 100, //11
                'category' => 'Booking Management',
                'slug' => 'booking',
                'enable_status' => 1,
            ],
            [
                'sort' => 110, //12
                'category' => 'Booking Management',
                'slug' => 'product',
                'enable_status' => 1,
            ],
            [
                'sort' => 120, //13
                'category' => 'Delivery Management',
                'slug' => 'delivery',
                'enable_status' => 1,
            ],
            [
                'sort' => 130, //14
                'category' => 'Delivery Management',
                'slug' => 'trip-issue',
                'enable_status' => 1,
            ],
            [
                'sort' => 140, //15
                'category' => 'Location Management',
                'slug' => 'location',
                'enable_status' => 1,
            ],
            [
                'sort' => 150, //16
                'category' => 'Location Management',
                'slug' => 'station',
                'enable_status' => 1,
            ],
            [
                'sort' => 160, //17
                'category' => 'Location Management',
                'slug' => 'direction',
                'enable_status' => 1,
            ],
            [
                'sort' => 170, //18
                'category' => 'Maintenance Management',
                'slug' => 'maintenance',
                'enable_status' => 1,
            ],
            [
                'sort' => 180, //19
                'category' => 'Maintenance Management',
                'slug' => 'maintenance-type',
                'enable_status' => 1,
            ],
            [
                'sort' => 190, //20
                'category' => 'Maintenance Management',
                'slug' => 'vehicle-inspection',
                'enable_status' => 1,
            ],
            [
                'sort' => 200, //21
                'category' => 'Fuel Management',
                'slug' => 'fuel',
                'enable_status' => 1,
            ],
            [
                'sort' => 210, //22
                'category' => 'Vendor Management',
                'slug' => 'vendor',
                'enable_status' => 1,
            ],
            [
                'sort' => 220, //23
                'category' => 'Part Management',
                'slug' => 'part',
                'enable_status' => 0,
            ],
            [
                'sort' => 230, //24
                'category' => 'Part Management',
                'slug' => 'part-category',
                'enable_status' => 0,
            ],
            [
                'sort' => 240, //25
                'category' => 'Service Management',
                'slug' => 'service',
                'enable_status' => 0,
            ],
            [
                'sort' => 250, //26
                'category' => 'Service Management',
                'slug' => 'service-item',
                'enable_status' => 0,
            ],
            [
                'sort' => 260, //27
                'category' => 'Report Management',
                'slug' => 'report',
                'enable_status' => 1,
            ],
            [
                'sort' => 270, //28
                'category' => 'Tank Management',
                'slug' => 'tank',
                'enable_status' => 1,
            ],
            [
                'sort' => 280, //29
                'category' => 'Setting Management',
                'slug' => 'setting',
                'enable_status' => 1,
            ],
            [
                'sort' => 191, //30
                'category' => 'Inspection Question Management',
                'slug' => 'inspection-question',
                'enable_status' => 1,
            ],
            [
                'sort' => 192, //31
                'category' => 'Inspection Question Management',
                'slug' => 'inspection-question-group',
                'enable_status' => 1,
            ],
            [
                'sort' => 193, //32
                'category' => 'Daily Inspection Management',
                'slug' => 'daily-inspection',
                'enable_status' => 1,
            ],
            [
                'sort' => 194, //33
                'category' => 'Daily Inspection Management',
                'slug' => 'daily-inspection-question',
                'enable_status' => 1,
            ],
            [
                'sort' => 111, //34
                'category' => 'Product Management',
                'slug' => 'product-inventory',
                'enable_status' => 1,
            ],
            [
                'sort' => 121, //35
                'category' => 'Issue Management',
                'slug' => 'issue',
                'enable_status' => 1,
            ],
            [
                'sort' => 122, //36
                'category' => 'Feedback Management',
                'slug' => 'feedback',
                'enable_status' => 1,
            ],
            [
                'sort' => 1000, //37
                'category' => 'Notification Management',
                'slug' => 'notification',
                'enable_status' => 1,
            ],
            [
                'sort' => 112, //38
                'category' => 'Product Management',
                'slug' => 'product-stock-qty-status',
                'enable_status' => 1,
            ],
            [
                'sort' => 91, //39
                'category' => 'Vehicle Management',
                'slug' => 'vehicles-&-compartments-availability-status',
                'enable_status' => 1,
            ],
            [
                'sort' => 161, //40
                'category' => 'Location Management',
                'slug' => 'station-type',
                'enable_status' => 1,
            ],
            [
                'sort' => 162, //41
                'category' => 'Product Reserve Management',
                'slug' => 'product-reserve',
                'enable_status' => 1,
            ],
            [
                'sort' => 163, //42
                'category' => 'Compartment Management',
                'slug' => 'compartment',
                'enable_status' => 1,
            ],
            [
                'sort' => 164, //43
                'category' => 'Repair Issue',
                'slug' => 'repair-issue',
                'enable_status' => 1,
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
            ['slug' => 'start'],//20
            ['slug' => 'complete'],//21
        ]);

        /**
         *  Permission
         */
        Permission::truncate();
        Module::find(1)->actions()->sync([1]);
        Module::find(2)->actions()->sync([1]);
        Module::find(3)->actions()->sync([1,2,3,4,9]); //User
        Module::find(4)->actions()->sync([1,2,3,4,9]); //Role
        Module::find(5)->actions()->sync([1,2,3,4]);
        Module::find(6)->actions()->sync([1,2,3,4,9]);
        Module::find(7)->actions()->sync([1,2,3,4]);
        Module::find(8)->actions()->sync([1,2,3,4]);
        Module::find(9)->actions()->sync([1]); // Driver Log
        Module::find(10)->actions()->sync([1,2,3,4]);
        Module::find(11)->actions()->sync([1,2,3,4,9,8]);// Booking
        Module::find(12)->actions()->sync([1,2,3,4,9]); //Product
        Module::find(13)->actions()->sync([1,2,3,14,8,9,20,21]);//Delivery
        Module::find(14)->actions()->sync([1,2,3,4,9]); //Trip Issue
        Module::find(15)->actions()->sync([1,2,3,4]);
        Module::find(16)->actions()->sync([1,2,3,4,9]);
        Module::find(17)->actions()->sync([1,2,3,4,9]); // Direction or Route
        Module::find(18)->actions()->sync([1,2,3,4,9,10]); //Maintenance
        Module::find(19)->actions()->sync([1,2,3,4]);
        Module::find(20)->actions()->sync([1,2,3,4,12,9]);//vehicle-inspection
        Module::find(21)->actions()->sync([1,2,3,4]);
        Module::find(22)->actions()->sync([1,2,3,4,9]); // Vendor
        Module::find(23)->actions()->sync([1,2,3,4]);
        Module::find(24)->actions()->sync([1,2,3,4]);
        Module::find(25)->actions()->sync([1,2,3,4]);
        Module::find(26)->actions()->sync([1,2,3,4]);
        Module::find(27)->actions()->sync([11]);
        Module::find(28)->actions()->sync([1,2,3,4]);
        Module::find(29)->actions()->sync([3]); //setting
        Module::find(30)->actions()->sync([1,2,3,4,9]);//inspection question
        Module::find(31)->actions()->sync([1,2,3,4,9]);//inspection question group
        Module::find(34)->actions()->sync([1,2,4,8,10,13]);//Product inventory
        Module::find(35)->actions()->sync([1,2]);//issue11
        Module::find(36)->actions()->sync([1,2]);//feedback
        Module::find(37)->actions()->sync([15,16,18,19]);//notification
        Module::find(38)->actions()->sync([1]);//product-stock-qty-status
        Module::find(39)->actions()->sync([1]);//vehicles-&-compartments-availability-status
        Module::find(40)->actions()->sync([1, 2, 3, 4,9]); //Station type
        Module::find(41)->actions()->sync([1, 2, 4, 9, 13]); // Product reserve history
        Module::find(42)->actions()->sync([1, 3, 2, 4, 9]); // Compartment
        Module::find(43)->actions()->sync([1, 3, 2, 4, 9]); // Repair Issue
    }
}
