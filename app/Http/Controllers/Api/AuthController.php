<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\UpdateProfileRequest;
use App\Helpers\ApiResponse;


class AuthController extends Controller
{

    public function login(LoginRequest $request)
    {

    // Tentukan field login
    $login = $request->input('username');

    $field = filter_var($login, FILTER_VALIDATE_EMAIL)
        ? 'email'
        : 'username';

    $credentials = [
        $field => $login,
        'password' => $request->password,
    ];

    if (! $token = auth('api')->attempt($credentials)) {
        return response()->json([
            'status' => false,
            'message' => 'Invalid credentials'
        ], 401);
    }

    return ApiResponse::success([
        'access_token' => $token,
        'token_type' => 'bearer',
        'expires_in' => auth('api')->factory()->getTTL() * 60,
        'user' => ['username' => auth('api')->user()->username],
    ], 'Login successful');
}

    public function refresh()
{
    return ApiResponse::success([
        'access_token' => auth('api')->refresh(),
        'token_type' => 'bearer',
        'expires_in' => auth('api')->factory()->getTTL() * 60,
        'user' => auth('api')->user(),
    ], 'Token refreshed successfully');
}

    public function profile()
    {
        return response()->json(auth('api')->user());
    }

    public function updateProfile(UpdateProfileRequest $request)
    {
        $user = auth('api')->user();
        $user->update($request->only('name','username'));

        return response()->json([
            'status' => true,
            'user' => $user
        ]);
    }

    public function logout()
    {
    auth('api')->logout();

    return response()->json([
        'status' => true,
        'message' => 'Successfully logged out'
    ]);
    }
    
}
