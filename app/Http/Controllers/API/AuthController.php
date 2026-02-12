<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Passport\Bridge\RefreshTokenRepository;

/**
 * Controller for handling authentication operations.
 */
class AuthController extends Controller
{
    /**
     * Register a new user and generate an API token.
     *
     * @param RegisterRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function register(RegisterRequest $request) {
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        $token = $user->createToken(('API Token'))->accessToken;
        
        return response()->json([
            'user'=> new UserResource($user),
            'token' => $token,
        ]);
    }

    /**
     * Authenticate user and generate an API token.
     *
     * @param LoginRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function login(LoginRequest $request) {
        $credentials = $request->only('email','password');
        if(!Auth::attempt($credentials)) {
            return response()->json([
                'message' => 'Invalid credentials',
            ], 401);
        }
        
        $user = Auth::user();
        $token = $user->createToken('API Token')->accessToken;
        
        return response()->json([
            'user' => new UserResource($user),
            'token' => $token,
        ]);
    }

    /**
     * Get the authenticated user's information.
     *
     * @param Request $request
     * @return UserResource
     */
    public function user(Request $request) {
        return new UserResource($request->user());
    }

    /**
     * Revoke the user's access token and refresh token.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function logout(Request $request) {
        $token = $request->user()->token();
        $token->revoke();

        app(RefreshTokenRepository::class)->revokeRefreshToken($token->id);
        
        return response()->json([
            'message' => 'Logged out successfully',
        ]);
    }
}
