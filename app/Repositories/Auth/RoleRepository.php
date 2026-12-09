<?php

namespace App\Repositories\Auth;

use App\Interfaces\Auth\RoleRepositoryInterface;
use App\Models\Auth\Role;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class RoleRepository implements RoleRepositoryInterface
{
    public function getPaginated(?string $search, int $limit): LengthAwarePaginator
    {
        $role = Role::query()->select('id','name','status','description','slug');
        if($search) {
            $role->where('name','like',"%{$search}%");
        }

        return $role->orderBy('id','DESC')->paginate($limit);
    }

    public function show(int|string $id): Role 
    {
        return Role::findOrFail($id);
    }

    public function store(array $data): Role
    {
        return Role::create($data);
    }

    public function update(array $data, string|int $id): Role
    {
        $role = Role::findOrFail($id);
        $role->update($data);
        return $role;
    }

    public function destroy(int|string $id): bool 
    {
        return Role::where('id',$id)->delete();
    }
}
