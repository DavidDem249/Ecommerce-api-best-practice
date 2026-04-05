<?php

namespace Modules\Auth\Services;

use Illuminate\Support\Str;
// use Modules\User\Models\User;
use App\Models\User as BaseUser;
use Modules\User\App\Models\User;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;

class TokenService
{
    public function generateAccessToken(User $user): string
    {
        return JWTAuth::fromUser($user);
    }

    public function generateRefreshToken(): string
    {
        return Str::random(64);
    }

    public function hashRefreshToken(string $token): string
    {
        return hash('sha256', $token);
    }

    public function getAccessTokenExpiration(): int
    {
        // return auth()->factory()->getTTL() * 60;
        return auth('api')->factory()->getTTL() * 60;
    }
}
