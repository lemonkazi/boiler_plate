<?php

namespace App\Application\Services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

/**
 * Authentication Service
 *
 * SOLID: Single Responsibility Principle (SRP)
 * This service handles all authentication-related business logic.
 */
class AuthService
{
    /**
     * Register a new user
     */
    public function register(array $data): User
    {
        $data['password'] = Hash::make($data['password']);

        // Assign default user role if not specified
        if (!isset($data['role_id'])) {
            $userRole = \App\Domain\Entities\Role::where('name', 'user')->first();
            $data['role_id'] = $userRole?->id;
        }

        return User::create($data);
    }

    /**
     * Attempt to log in a user via API (Passport)
     */
    public function loginViaAPI(array $credentials): ?array
    {
        if (!Auth::attempt($credentials)) {
            return null;
        }

        $user = Auth::user();
        $token = $user->createToken('API Token')->accessToken;

        return [
            'user' => $user,
            'token' => $token,
        ];
    }

    /**
     * Attempt to log in a user via Web
     */
    public function loginViaWeb(array $credentials, bool $remember = false): bool
    {
        return Auth::attempt($credentials, $remember);
    }

    /**
     * Log out user via API (revoke token)
     */
    public function logoutViaAPI(User $user): void
    {
        $user->token()->revoke();
    }

    /**
     * Log out user via Web
     */
    public function logoutViaWeb(): void
    {
        Auth::logout();
    }

    /**
     * Get authenticated user
     */
    public function getAuthenticatedUser(): ?User
    {
        return Auth::user();
    }
}

