<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $user = User::all();
        return response()->json($user);
    }

    public function checkUserName()
    {
        $user = User::where('name', 'mena')->first();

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
