<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\UserResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    /**
     * Authenticate user (Login)
     *
     * Authenticate an employee using email and password credentials, returning a Sanctum access token for subsequent requests.
     *
     * @group Authentication
     *
     * @unauthenticated
     *
     * @bodyParam email string required The email of the employee. Example: admin@employee.com
     * @bodyParam password string required The password of the employee account. Example: password
     */
    public function login(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('email', $validated['email'])->first();

        if (! $user || ! Hash::check($validated['password'], $user->password)) {
            return response()->json([
                'status' => 'error',
                'message' => __('Invalid email or password credentials.'),
            ], 401);
        }

        // Revoke old mobile tokens if any (optional, keep it clean)
        $user->tokens()->where('name', 'mobile-token')->delete();

        $token = $user->createToken('mobile-token')->plainTextToken;

        return response()->json([
            'status' => 'success',
            'token' => $token,
            'user' => new UserResource($user),
        ]);
    }

    /**
     * Log out user (Logout)
     *
     * Revokes the active Sanctum bearer token used to authenticate the current mobile device request.
     *
     * @group Authentication
     *
     * @authenticated
     */
    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'status' => 'success',
            'message' => __('Successfully logged out and token revoked.'),
        ]);
    }
}
