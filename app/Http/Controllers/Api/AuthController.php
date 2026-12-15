<?php

namespace App\Http\Controllers\Api;

use App\Exceptions\ApiException;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function login(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('email', $validated['email'])->first();

        if (! $user || ! Hash::check($validated['password'], $user->password)) {
            throw new ApiException('UNAUTHENTICATED', 'Thông tin đăng nhập không chính xác.', 401);
        }

        $sessionSecret = base64_encode(random_bytes(32));
        $newToken = $user->createToken('unity-client', ['*'], now()->addHours(24));

        $newToken->accessToken->forceFill([
            'session_secret_encrypted' => Crypt::encryptString($sessionSecret),
        ])->save();

        return response()->json([
            'data' => [
                'token' => $newToken->plainTextToken,
                'session_secret' => $sessionSecret,
                'expires_at' => $newToken->accessToken->expires_at?->toIso8601String(),
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                ],
            ],
            'request_id' => $request->attributes->get('request_id') ?? $request->header('X-Request-Id', (string) Str::uuid()),
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()?->delete();

        return response()->json([
            'data' => ['logged_out' => true],
            'request_id' => $request->attributes->get('request_id') ?? $request->header('X-Request-Id', (string) Str::uuid()),
        ]);
    }
}
