<?php

namespace App\Interfaces\Auth;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use App\Models\Auth\Menu;

interface MenuRepositoryInterface
{
    public function getPaginated(?string $search, int $limit): LengthAwarePaginator;
    public function store(array $data): Menu;
    public function show(int|string $id): Menu;
    public function update(array $data, int|string $id): Menu;
    public function destroy(int|string $id): bool;

    public function getMenuByParentId(int|string $parentId): Menu;
}