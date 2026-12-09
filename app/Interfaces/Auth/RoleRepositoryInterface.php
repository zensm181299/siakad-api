<?php

namespace App\Interfaces\Auth;

use App\Models\Auth\Role;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface RoleRepositoryInterface
{
    public function getPaginated(?string $search, int $limit): LengthAwarePaginator;
    public function show(int|string $id): Role;
    public function store(array $data): Role;
    public function update(array $data, string|int $id): Role;
    public function destroy(string|int $id): bool;
}