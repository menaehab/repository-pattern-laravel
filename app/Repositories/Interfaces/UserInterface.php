<?php

namespace App\Repositories\Interfaces;

interface UserInterface
{
    public function getAllUsers();
    public function checkUserName($name);
}
