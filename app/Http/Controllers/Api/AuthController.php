<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Auth\LoginRequest;
use App\Http\Resources\Api\UserResource;
use App\Traits\ApiResponse;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    use ApiResponse;

    /**
     * Login user and return a token
     */
    public function login(LoginRequest $request)
    {
        $validated = $request->safe()->only(['email', 'password']); /** For now, we only need email and password */
        if (! Auth::attempt($validated)) {
            return $this->errorResponse('Credenciales inválidas', 401);
        }

        $user = Auth::user();
        $user->tokens()->delete(); /** Delete all previous tokens */
        $token = $user->createToken('auth_token')->plainTextToken;

        $userResource = new UserResource($user);

        return $this->successResponse(['token' => $token, 'user' => $userResource], 'Inicio de sesión exitoso');
    }
}
