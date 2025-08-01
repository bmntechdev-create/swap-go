<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Permission::updateOrCreate(['guard_name' => 'web', 'name' => 'View Dashboard'], ['module' => 'Dashboard']);

        //users 
        Permission::updateOrCreate(['guard_name' => 'web', 'name' => 'View Users'], ['module' => 'Users']);
        Permission::updateOrCreate(['guard_name' => 'web', 'name' => 'Create Users'], ['module' => 'Users']);
        Permission::updateOrCreate(['guard_name' => 'web', 'name' => 'Edit Users'], ['module' => 'Users']);
        Permission::updateOrCreate(['guard_name' => 'web', 'name' => 'Delete Users'], ['module' => 'Users']);
        Permission::updateOrCreate(['guard_name' => 'web', 'name' => 'Change Users Status'], ['module' => 'Users']);
        Permission::updateOrCreate(['guard_name' => 'web', 'name' => 'Update Users Password'], ['module' => 'Users']);

        //roles
        Permission::updateOrCreate(['guard_name' => 'web', 'name' => 'View Roles'], ['module' => 'Roles']);
        Permission::updateOrCreate(['guard_name' => 'web', 'name' => 'Create Roles'], ['module' => 'Roles']);
        Permission::updateOrCreate(['guard_name' => 'web', 'name' => 'Edit Roles'], ['module' => 'Roles']);
        Permission::updateOrCreate(['guard_name' => 'web', 'name' => 'Delete Roles'], ['module' => 'Roles']);
    }
}
