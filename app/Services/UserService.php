<?php

namespace App\Services;


class UserService
{
    public function checkUser($user)
    {
        if (!$user) {
            return response()->json(['message' => 'User not found'], 404);
        }

        if ($user->name === 'mena') {
            return response()->json(['message' => 'User name is mena'], 200);
        } else {
            return response()->json(['message' => 'User name is not mena'], 200);
        }
    }
}
