<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function register(RegisterRequest $request)
    {
        $data = $request->validated();
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
        ]);
        $token = $user->createToken('api_token')->plainTextToken;

        return $this->successResponse("User Registered Successfully", ['user' => new UserResource($user), 'token' => $token], 201);
    }

    public function login(LoginRequest $request)
    {
        $data = $request->validated();
        if (!Auth::attempt($data)) {
            return $this->errorResponse("Email or Password incorrect", null, 401);
        }
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $token = $user->createToken("api_token")->plainTextToken;
        return $this->successResponse("User Logged In Successfully", ['user' => new UserResource($user), 'token' => $token], 200);
    }

    public function profile(Request $request)
    {
        return $this->successResponse("User Profile Retrieved Successfully", new UserResource($request->user()), 200);
    }
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return $this->successResponse("User Logged out Successfully", null, 200);
    }
}
