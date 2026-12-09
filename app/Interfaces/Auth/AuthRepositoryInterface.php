<?php

namespace App\Interfaces\Auth;

use App\Models\Auth\User;

interface AuthRepositoryInterface
{
    public function createUser(array $data): User;
    public function findByEmail(string $email): ?User;
    public function assignRoleBySlug(User $user, string $slug): void;
}