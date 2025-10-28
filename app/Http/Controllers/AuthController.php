<?php

namespace App\Http\Controllers;

use App\Http\Requests\Api\LoginUserRequest;
use App\Models\User;
use App\Traits\ApiResponses;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    use ApiResponses;
    public function login(LoginUserRequest $request)
    {
        $request->validated($request->all());
        if (!Auth::attempt($request->only('email', 'password'))) {
            return $this->error("Invalid credentials", null);
        }

        $user = User::firstWhere('email', $request->email);
        $token = $user->createToken(
            'Api token for' . $user->email,
            ['*'],
            now()->addMonth(),
        )->plainTextToken;

        return $this->ok(
            "Authenticated",
            $token,
        );
    }

    public function register()
    {
        return $this->ok("Registered", null);
    }

    public function logout(Request $request)
    {
        $request->user->currentAccessToken()->delete();

        $this->ok("OK", null);
    }
}
