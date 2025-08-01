<?php

namespace App\Repositories\User;

use Exception;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleRepository
{

    public function getAllRoles()
    {
        return Role::get();
    }



    public function permissionsData()
    {

        $permissions = Permission::where('guard_name', 'web')->get();

        // dd($permissions);

        $data['count'] = $permissions->count();
        $data['permission'] = [];
        foreach ($permissions as $permission) {

            // dd($permission);
            // dd($permission->module == 'Dashboard');

            if ($permission->module == 'Dashboard') {
                $data['permission']['Dashboard'][] = $permission;
            } else if ($permission->module == 'Users') {
                $data['permission']['Users'][] = $permission;
            } else if ($permission->module == 'Roles') {
                $data['permission']['Roles'][] = $permission;
            }
        }

        return $data;
    }

    public function delete($role)
    {

        if ($role->users->count() > 0) {

            throw new Exception('This role has user cannot Delete', 400);
            return;
        } else {

            $role->delete();
        }
    }























    // public function store($data)
    // {

    //     $location = Location::create([
    //         'name' => $data['name']
    //     ]);

    //     return $location;
    // }

    // public function update($data, $location)
    // {
    //     $location->name = $data['name'];
    //     $location->save();
    //     return $location;
    // }

    // public function getAllLocations()
    // {
    //     return Location::get();
    // }

    // public function getAllActiveLocations()
    // {
    //     return Location::where('status', true)->get();
    // }

    // public function changeStatus($location)
    // {

    //     $location->status = !$location->status;
    //     $location->save();
    //     return true;
    // }

    // public function destroy($location)
    // {
    //     $location->delete();
    //     return true;
    // }
}
