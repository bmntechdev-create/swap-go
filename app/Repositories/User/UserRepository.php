<?php

namespace App\Repositories\User;

use App\Models\User;
use App\Models\User\UserGroup;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserRepository
{

    public function createUser($data)
    {

        $role = Role::where('id', $data['role'])->pluck('name')->first();

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'status' => true,
            'password' => $data['password'],
        ]);
        $user->assignRole($role);
        return $user;
    }

    public function update(User $user, $data)
    {
        $roles = Role::where('id', $data['role'])->pluck('name')->first();
        $user->name = $data['name'];
        $user->email = $data['email'];

        $user->save();
        if (!$user->roles->isEmpty() && $roles) {
            foreach ($user->roles as $role) {
                $user->removeRole($role->name);
            }
        }
        $user->assignRole($roles);
        return $user;
    }

    public function changePassword(User $user, $data)
    {
        // $user->password = Hash::make($data['password']);
        // $user->save();
        // return $user;
    }

    public function updateStatus(User $user)
    {
        $user->status = !$user->status;
        $user->save();
        return $user;
    }

    public function updatePassword($data, $user)
    {
        $user->password = Hash::make($data['password']);
        $user->save();

        return $user;
    }

    public function deleteUser(User $user)
    {
        $user->delete();
        // PasswordResetToken::where('email', $user->email)->delete();
    }

    public function getAllActiveUsers()
    {
        return User::where('status', true)->get();
    }

    public function getAllUsers()
    {
        return User::get();
    }
}
