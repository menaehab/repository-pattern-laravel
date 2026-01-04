<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Repositories\Interfaces\UserInterface;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function __construct(protected UserInterface $userRepository)
    {

    }
    public function index()
    {
        $user = $this->userRepository->getAllUsers();
        return response()->json($user);
    }

    public function checkUserName()
    {
        $user = $this->userRepository->checkUserName('mena');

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
