<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\ApiBaseController;
use App\Http\Requests\AdminLoginRequest;
use App\Http\Requests\AdminChangePasswordRequest;
use App\Http\Resources\AdminUserResource;
use App\Http\Resources\SessionResource;
use App\Services\UserSessionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Laravel\Sanctum\PersonalAccessToken;

class AuthController extends ApiBaseController
{
    public function login(AdminLoginRequest $request, UserSessionService $userSessionService): JsonResponse
    {
        $login = $userSessionService->login($request->validated());

        if ($login === null) {
            return $this->errorResponse('Invalid email or password.', 401);
        }

        return $this->successResponse([
            'token' => $login['token'],
            'token_type' => 'Bearer',
            'user' => AdminUserResource::make($login['user']),
        ], 'Login successful.');
    }

    public function changePassword(AdminChangePasswordRequest $request, UserSessionService $userSessionService): JsonResponse
    {
        $userSessionService->changePassword($request->user(), $request->validated());

        return $this->successResponse([], 'Password changed successfully.');
    }

    public function logout(Request $request): JsonResponse
    {
        $token = $request->user()->currentAccessToken();

        if ($token instanceof PersonalAccessToken) {
            $token->delete();
        }

        return $this->successResponse([], 'Logout successful.');
    }

    public function me(Request $request): JsonResponse
    {
        return $this->successResponse(AdminUserResource::make($request->user()), 'Current user retrieved successfully.');
    }

    public function sessions(Request $request, UserSessionService $userSessionService): JsonResponse
    {
        $sessions = $userSessionService->sessionsFor($request->user());

        return $this->paginatedResponse(SessionResource::collection($sessions), 'Sessions retrieved successfully.');
    }

    public function revokeSession(Request $request, string $session, UserSessionService $userSessionService): JsonResponse
    {
        $userSessionService->revokeSession($request->user(), $session);

        return $this->successResponse([], 'Session revoked successfully.');
    }

    public function logoutAll(Request $request, UserSessionService $userSessionService): JsonResponse
    {
        $userSessionService->revokeAll($request->user());

        return $this->successResponse([], 'All sessions revoked successfully.');
    }
}
