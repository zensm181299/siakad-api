<?php

namespace App\Services\Auth;

use App\Interfaces\Auth\RoleRepositoryInterface;
use App\Models\Auth\Role;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class RoleService
{
    public function __construct(
        protected RoleRepositoryInterface $roleRepository
    ){}

    public function listRole(?string $search, int $limit): LengthAwarePaginator
    {
        return $this->roleRepository->getPaginated($search,$limit);
    }

    public function storeRole(array $data): Role
    {
        $data['slug'] = Str::slug($data['name'], '_');
        return $this->roleRepository->store($data);
    }

    public function detailRole(string|int $id): Role 
    {
        return $this->roleRepository->show($id);
    }

    public function updateRole(array $data, string|int $id): Role 
    {
        $data['slug'] = Str::slug($data['name'], '_');
        return $this->roleRepository->update($data,$id);
    }

    public function deleteRole(string|id $id): bool 
    {
        return $this->roleRepository->destroy($id);
    }
}