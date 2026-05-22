<?php

namespace App\Http\Controllers\Auth;

use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request): JsonResponse
    {
        $request->validate(
            [
                'email'    => 'required|email',
                'password' => 'required',
            ]
        );

        $user = User::query()->where('email', $request->get('email'))->first();
        if (!$user) {
            return ApiResponse::error('Invalid Email. User Does Not Exist', [], 401);
        }

        if (!Hash::check($request->get('password'), $user->password)) {
            return ApiResponse::error('Invalid Email or Password', [], 401);
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return ApiResponse::success('Success', [
            'access_token' => $token,
            'token_type'   => 'Bearer',
            'user'         => $user->toArray()
        ]);
    }

    public function logout()
    {
        auth()->user()->tokens()->delete();

        return response()->json('success', 200);
    }

    public function getUser(): JsonResponse
    {
        return ApiResponse::success('Success', auth()->user());
    }
}
