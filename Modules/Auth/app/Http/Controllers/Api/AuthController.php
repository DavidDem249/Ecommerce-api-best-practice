<?php

namespace Modules\Auth\Http\Controllers\Api;

use App\Http\Controllers\Api\BaseController;
use Illuminate\Http\Request;
use Modules\Auth\Http\Requests\LoginRequest;
use Modules\Auth\Http\Requests\RegisterRequest;
use Modules\Auth\Services\AuthService;

class AuthController extends BaseController
{
    
    public function __construct(protected AuthService $authService)
    {
    }

    /**     
    *  @deprecated Use register(RegisterRequest $request) instead
    **/
    /*public function register(Request $request)
    {
        $data = $request->only('name', 'email', 'password', 'password_confirmation', 'phone');
        $result = $this->authService->register($data);

        if (!$result) {
            return response()->json([
                'message' => 'Registration failed'
            ], 400);
        }

        return $this->sendResponse($result, 'Registration successful');
    }*/

    /**
     * Créer un nouvel utilisateur et générer un token d'accès
     * @param RegisterRequest $request
     * @return \Illuminate\Http\JsonResponse
     * 
     * Cette méthode est responsable de l'enregistrement d'un nouvel utilisateur. Elle valide les données d'entrée à l'aide de RegisterRequest, crée l'utilisateur, génère un token d'accès et un token de rafraîchissement, et enregistre l'historique de connexion. Enfin, elle retourne une réponse JSON avec les tokens et les informations de l'utilisateur.
    */

    public function register(RegisterRequest $request)
    {
        $result = $this->authService->register(
            $request->validated(),
            $request->ip(),
            $request->userAgent()
        );

        return $this->sendResponse($result, 'Registration successful');
    }


    public function login(LoginRequest $request)
    {
        $credentials = $request->only('email', 'password');
        $result = $this->authService->login(
            $credentials,
            $request->ip(),
            $request->userAgent()
        );

        if (!$result) {
            return response()->json([
                'message' => 'Invalid credentials'
            ], 401);
        }
        
        return $this->sendResponse($result, 'Login successful');
    }

    public function refreshToken(Request $request)
    {
        $refreshToken = $request->input('refresh_token');

        $result = $this->authService->refreshToken(
            $refreshToken,
            $request->ip(),
            $request->userAgent()
        );

        if (!$result) {
            return response()->json([
                'message' => 'Invalid refresh token'
            ], 401);
        }

        return $this->sendResponse($result, 'Token refreshed successfully');
    }

    public function logout(Request $request)
    {
        $refreshToken = $request->input('refresh_token');

        $result = $this->authService->logout($refreshToken);

        if (!$result) {
            return response()->json([
                'message' => 'Invalid refresh token'
            ], 401);
        }

        return $this->sendResponse(null, 'Logout successful');
    }
}
