<?php

namespace App\Services\Auth;

use Illuminate\Support\Facades\Auth;

class AuthService
{
    public function login(array $credentials, bool $remember = false): bool
    {
        return Auth::attempt($credentials, $remember);
    }

    public function logout(): void
    {
        Auth::logout();
    }

    public function redirectPathByRole(string $role): string
    {
        return match ($role) {
            'admin' => route('admin.dashboard'),
            'owner' => route('owner.dashboard'),
            default => route('login'),
        };
    }
}