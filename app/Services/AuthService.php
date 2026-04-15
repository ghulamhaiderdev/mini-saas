<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthService
{
    /**
     * Handle user registration logic.
     */
    public function register(array $data): array
    {
        $user = User::create([
            'merchant_id' => $data['merchant_id'] ?? null,
            'name'        => $data['name'],
            'email'       => $data['email'],
            'password'    => $data['password'],
        ]);

        $token = $user->createToken('api')->plainTextToken;

        return [
            'token' => $token,
            'user'  => $user->load('merchant'),
        ];
    }

    /**
     * Handle user login logic.
     *
     * @throws ValidationException
     */
    public function login(array $credentials): array
    {
        $user = User::where('email', $credentials['email'])->first();

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        $user->tokens()->delete();

        $token = $user->createToken('api')->plainTextToken;

        return [
            'token' => $token,
            'user'  => $user->load('merchant'),
        ];
    }

    /**
     * Handle user logout logic.
     */
    public function logout(User $user): void
    {
        $user->currentAccessToken()->delete();
    }
}
