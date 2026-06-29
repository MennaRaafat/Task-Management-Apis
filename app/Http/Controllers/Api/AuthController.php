<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Helpers\ApiResponse;

class AuthController extends Controller
{
    public function register(RegisterRequest $request)
    {
        $result = DB::transaction(function () use ($request) {

            $tenant = Tenant::create([
                'name' => $request->tenant_name,
            ]);

            $user = User::create([
                'tenant_id' => $tenant->id,
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
            ]);

            $token = $user->createToken('api-token')->plainTextToken;

            return compact('user', 'token');
        });

        return ApiResponse::success(
            [
                'user' => $result['user'],
                'token' => $result['token'],
            ],
            'Registration successful.',
            201
        );
    }

    public function login(LoginRequest $request)
    {
        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return ApiResponse::error(
                'Invalid credentials.',
                401
            );
        }

        $token = $user->createToken('api-token')->plainTextToken;

        return ApiResponse::success(
            [
                'token' => $token,
                'user' => $user,
            ],
            'Login Successful.',
            200
        );
    }

    public function logout()
    {
        auth()->user()->currentAccessToken()->delete();

        return ApiResponse::success(null, 'Logged out successfully.', 200);
    }
}
