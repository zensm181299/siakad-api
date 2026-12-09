<?php

namespace App\Services\Auth;

use App\Interfaces\Auth\AuthRepositoryInterface;
use App\Models\Auth\User;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;

class AuthService
{
    public function __construct(
        protected AuthRepositoryInterface $authRepository
    ){}

    public function register(array $data): array 
    {
        return DB::transaction(function () use ($data) {
            $user = $this->authRepository->createUser([
                'name'     => $data['name'],
                'email'    => strtolower(trim($data['email'])),
                'password' => Hash::make($data['password']),
                'status'   => true,
            ]);

            $this->authRepository->assignRoleBySlug($user, 'admin');

            $user->load('roles:id,name,slug');

            return $this->generateAuthPayload($user, $data['device_name'] ?? 'web');
        });
    }

    public function login(array $credential): array 
    {
        $email = strtolower(trim($credential['email']));
        $user = $this->authRepository->findByEmail($email);

        if(!$user || !Hash::check($credential['password'],$user->password)) {
            throw new AuthenticationException('Email atau password salah.');
        }

        if (!$user->status) {
            throw new AccessDeniedHttpException('Akun Anda sedang dinonaktifkan. Hubungi administrator.');
        }

        $deviceName = $credentials['device_name'] ?? 'web';

        // Hapus token lama di perangkat yang sama agar tidak menumpuk di database
        $user->tokens()->where('name', $deviceName)->delete();

        return $this->generateAuthPayload($user, $deviceName);
    }


    public function logout(User $user): void
    {
        $user->clearPermissionCache();
        $user->currentAccessToken()?->delete();
    }

    private function generateAuthPayload(User $user, string $deviceName): array
    {
        // Token berlaku 2 jam (sesuaikan dengan kebijakan keamanan kampus)
        $expiresAt = now()->addHours(2);

        $token = $user->createToken(
            name: $deviceName,
            abilities: ['*'],
            expiresAt: $expiresAt
        )->plainTextToken;

        return [
            'token'       => $token,
            'token_type'  => 'Bearer',
            'expires_at'  => $expiresAt->toIso8601String(),
            'user'        => $user,
            'roles'       => $user->roles->where('status', true)->pluck('slug')->values()->toArray(),
            'permissions' => $user->getAllPermissionNames(),
        ];
    }
}