<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use App\Services\UserService;
use App\Repositories\Interfaces\UserInterface;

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

        return app(UserService::class)->checkUser($user);
    }
}
