<?php

namespace Modules\Auth\Services;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
// use Modules\User\Models\User;
use App\Models\User as BaseUser;
use Modules\User\App\Models\LoginHistory;
use Modules\User\App\Models\User;
// use Modules\User\Models\LoginHistory;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;

class AuthService
{
    protected TokenService $tokenService;

    public function __construct(TokenService $tokenService)
    {
        $this->tokenService = $tokenService;
    }


    public function register(array $data, string $ip, ?string $userAgent = null): ?array
    {
        return DB::transaction(function () use ($data, $ip, $userAgent) {
            
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'] ?? null,
                'password' => Hash::make($data['password']),
                'active' => true,
            ]);

            $token = $this->tokenService->generateAccessToken($user);

            $payload = JWTAuth::setToken($token)->getPayload();

            $refreshToken = $this->tokenService->generateRefreshToken();

            LoginHistory::create([
                'user_id' => $user->id,
                'token_id' => $payload->get('jti'),
                'token_expires_at' => now()->addSeconds(
                    $this->tokenService->getAccessTokenExpiration()
                ),
                'refresh_token' => $this->tokenService->hashRefreshToken($refreshToken),
                'refresh_token_expires_at' => now()->addDays(7),
                'ip_address' => $ip,
                'user_agent' => $userAgent,
                'logged_in_at' => now(),
                'last_activity_at' => now(),
            ]);

            return [
                'access_token' => $token,
                'refresh_token' => $refreshToken,
                'token_type' => 'Bearer',
                'expires_in' => $this->tokenService->getAccessTokenExpiration(),
                'user' => $user,
            ];
        });
    }



    public function login(array $credentials, string $ip, ?string $userAgent = null): ?array
    {
        if (!$token = JWTAuth::attempt($credentials)) {
            return null;
        }

        $user = Auth::user();

        $payload = JWTAuth::setToken($token)->getPayload();

        $refreshToken = $this->tokenService->generateRefreshToken();

        LoginHistory::create([
            'user_id' => $user->id,
            'token_id' => $payload->get('jti'),
            'token_expires_at' => now()->addSeconds(
                $this->tokenService->getAccessTokenExpiration()
            ),
            'refresh_token' => $this->tokenService->hashRefreshToken($refreshToken),
            'refresh_token_expires_at' => now()->addDays(7),
            'ip_address' => $ip,
            'user_agent' => $userAgent,
            'logged_in_at' => now(),
            'last_activity_at' => now(),
        ]);

        return [
            'access_token' => $token,
            'refresh_token' => $refreshToken,
            'token_type' => 'Bearer',
            'expires_in' => $this->tokenService->getAccessTokenExpiration(),
            'user' => $user,
        ];
    }

    public function refreshToken(string $refreshToken, string $ip, ?string $userAgent = null): ?array
    {
        $hashedToken = $this->tokenService->hashRefreshToken($refreshToken);

        $session = LoginHistory::query()
            ->where('refresh_token', $hashedToken)
            ->whereNull('logged_out_at')
            ->first();

        if (!$session || $session->refresh_token_expires_at < now()) {
            return null;
        }

        $user = User::find($session->user_id);

        if (!$user) {
            return null;
        }

        $accessToken = $this->tokenService->generateAccessToken($user);

        $payload = JWTAuth::setToken($accessToken)->getPayload();

        $newRefreshToken = $this->tokenService->generateRefreshToken();

        $session->update([
            'token_id' => $payload->get('jti'),
            'token_expires_at' => now()->addSeconds(
                $this->tokenService->getAccessTokenExpiration()
            ),
            'refresh_token' => $this->tokenService->hashRefreshToken($newRefreshToken),
            'refresh_token_expires_at' => now()->addDays(7),
            'ip_address' => $ip,
            'user_agent' => $userAgent,
            'last_activity_at' => now(),
        ]);

        return [
            'access_token' => $accessToken,
            'refresh_token' => $newRefreshToken,
            'token_type' => 'Bearer',
            'expires_in' => $this->tokenService->getAccessTokenExpiration(),
        ];
    }

    public function logout(string $tokenId): void
    {
        LoginHistory::query()
            ->where('token_id', $tokenId)
            ->whereNull('logged_out_at')
            ->update([
                'logged_out_at' => now(),
            ]);

        JWTAuth::invalidate(JWTAuth::getToken());
    }
}