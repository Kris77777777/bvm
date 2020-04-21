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
            ], [
                'sort' => 2,
                'category' => 'User Management',
                'slug' => 'user'
            ], [
                'sort' => 3,
                'category' => 'User Management',
                'slug' => 'role'
            ], [
                'sort' => 4,
                'category' => 'Maintenance Management',
                'slug' => 'maintenance'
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
            ['slug' => 'approve'],
            ['slug' => 'reject'],
        ]);

        /**
         *  Permission
         */
        Permission::truncate();
        Module::find(1)->actions()->sync([1]);
        Module::find(2)->actions()->sync([1,2,3,4,5]);
        Module::find(3)->actions()->sync([1,2,3,4,5]);
        Module::find(4)->actions()->sync([1,2,3,4,8,9]);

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
            'name' => 'Admin',
            'email' => 'master@admin.com',
            'password' => bcrypt('password')
        ]);
        $user->roles()->sync([1]);
    }
}
