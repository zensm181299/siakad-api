<?php

namespace App\Repositories\Auth;

use App\Models\Auth\User;
use App\Models\Auth\Role;
use App\Interfaces\Auth\AuthRepositoryInterface;

class AuthRepository implements AuthRepositoryInterface
{
    public function createUser(array $data): User
    {
        return User::create($data);
    }

    public function findByEmail(string $email): ?User
    {
        return User::query()
                ->with(['roles:id,name,slug,status'])
                ->where('email',$email)
                ->first();
    }

    public function assignRoleBySlug(User $user, string $slug): void
    {
        $role = Role::where('slug',$slug)
                ->where('status','enable')
                ->firstOrFail();

        $user->roles()->syncWithoutDetaching([$role->id]);
    }
}