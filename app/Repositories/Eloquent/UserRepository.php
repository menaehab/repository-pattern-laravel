<?php

namespace App\Repositories\Eloquent;

use App\Models\User;
use App\Repositories\Interfaces\UserInterface;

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
