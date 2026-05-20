<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\School;
use App\Models\User;
use App\Traits\ApiResponse;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    use ApiResponse;

    public function login(LoginRequest $request)
    {
        if (!$token = auth('api')->attempt($request->validated())) {
            return $this->errorResponse('Invalid credentials.', ['email' => ['Invalid email or password.']], 401);
        }

        $user = auth('api')->user()->load('school');
        return $this->successResponse('Login successful.', [
            'token' => $token,
            'user' => $user,
            'role' => $user->role,
            'school_id' => $user->school_id,
        ]);
    }

    public function register(RegisterRequest $request)
    {
        $data = $request->validated();
        School::findOrFail($data['school_id']);
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => 'teacher',
            'school_id' => $data['school_id'],
        ]);

        return $this->successResponse('Registration successful.', $user->load('school'), [], 201);
    }

    public function logout()
    {
        auth('api')->logout(true);
        return $this->successResponse('Logout successful.');
    }

    public function me()
    {
        return $this->successResponse('Profile fetched.', auth('api')->user()->load('school'));
    }
}
