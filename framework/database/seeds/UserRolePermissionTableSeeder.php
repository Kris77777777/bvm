<?php

use Illuminate\Database\Seeder;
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
		$this->call(PermissionTableSeeder::class);

        /**
         *  Admin Role
         */
        $role = Role::updateOrCreate(['id' => 1], [
            'id' => 1,
            'name' => 'Admin',
            'description' => 'Admin',
            'enable_status' => 1
        ]);
        $role->permissions()->sync(Permission::all()->pluck('id'));

        /**
         * Admin User
         */
        $user = User::withTrashed()->updateOrCreate(['id' => 1], [
            'id' => 1,
            'name' => 'Master Admin',
            'email' => 'master@admin.com',
            'status' => 'approved',
            'password' => bcrypt('password'),
            'deleted_at' => null
        ]);
        $user->roles()->sync([1]);
    }
}
