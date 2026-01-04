<?php

namespace App\Repositories\Interfaces;

use App\Models\User;


class UserRepository implements UserInterface
{
    public function getAllUsers()
    {
        return User::all();
    }

    public function checkUserName($name)
    {
        return User::where('name', $name)->first();
    }
}
