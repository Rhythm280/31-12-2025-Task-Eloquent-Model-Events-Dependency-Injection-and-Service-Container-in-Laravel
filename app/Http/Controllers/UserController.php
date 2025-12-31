<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateUserRequest;
use App\Services\UserServiceInterface;

/**
 * Our Controller classes are only responsible for handling the HTTP request and response. They should not be responsible for the business logic, service creation, etc.
 */
class UserController extends Controller
{
    public function __construct(private UserServiceInterface $service) {}


    public function createUser(CreateUserRequest $request)
    {
        // $service = new UserService(); // here controller is depending on a concrete class instead of an interface. which will lead to problem in future if the Logic changes in the service layer, e switch the implementation of the service layer, or if the UserSerice needs constructor arguments.
        $user = $this->service->createUser($request->validated());
        return response()->json([
            'message' => 'User created successfully',
            'user' => $user,
        ], 201);

        // Log::info('Creating user', [inside my controller i am doing this: 
        //     'name' => $request->name,
        //     'email' => $request->email
        // ]);

        // $user = User::Create($request->validated());
        // Log::info('User created', ['user' => $user]);
        // return response()->json([
        //     'message' => 'User created successfully',
        //     'user' => $user,
        // ], 201);
    }
}
