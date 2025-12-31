<?php

namespace App\Services\Implementation;

use App\Http\Requests\CreateUserRequest;
use App\Models\User;
use App\Services\UserServiceInterface;

class UserService implements UserServiceInterface
{
    public function createUser(array $data)
    {
        $user = User::Create($data);
        return $user;
    }
}
