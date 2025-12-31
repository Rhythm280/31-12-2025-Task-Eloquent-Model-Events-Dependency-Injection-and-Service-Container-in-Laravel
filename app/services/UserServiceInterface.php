<?php

namespace App\Services;

use App\Http\Requests\CreateUserRequest;
use App\Models\User;

interface UserServiceInterface
{
    public function createUser(array $data);
}
