<?php

namespace App\Http\Controllers\API\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Resources\Auth\AuthResource;
use App\Http\Resources\Auth\UserResource;
use App\Services\Auth\AuthService;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;

class AuthController extends Controller
{
    public function __construct(
        protected AuthService $authService
    ) {}

    public function register(RegisterRequest $request): JsonResponse
    {
        try {
            $authData = $this->authService->register($request->validated());

            return $this->successResponse(
                new AuthResource($authData),
                'Registrasi berhasil'
            );
        } catch (\Exception $e) {
            return $this->errorResponse('Gagal melakukan registrasi', 500, $e->getMessage());
        }
    }

    public function login(LoginRequest $request): JsonResponse
    {
        try {
            $authData = $this->authService->login($request->validated());

            return $this->successResponse(
                new AuthResource($authData),
                'Login berhasil'
            );
        } catch (AuthenticationException $e) {
            return $this->errorResponse($e->getMessage(), 401);
        } catch (AccessDeniedHttpException $e) {
            return $this->errorResponse($e->getMessage(), 403);
        } catch (\Exception $e) {
            return $this->errorResponse('Gagal melakukan login', 500, $e->getMessage());
        }
    }

    public function logout(Request $request): JsonResponse
    {
        try {
            $this->authService->logout($request->user());

            return $this->successResponse([], 'Logout berhasil');
        } catch (\Exception $e) {
            return $this->errorResponse('Gagal melakukan logout', 500, $e->getMessage());
        }
    }

    public function me(Request $request): JsonResponse
    {
        $user = $request->user()->load('roles:id,name,slug,status');

        return $this->successResponse([
            'user'        => new UserResource($user),
            'roles'       => $user->roles->where('status', true)->pluck('slug')->values()->toArray(),
            'permissions' => $user->getAllPermissionNames(),
        ], 'Profil pengguna berhasil dimuat');
    }
}