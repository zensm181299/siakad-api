<?php

namespace App\Repositories\Auth;

use App\Models\Auth\Menu;
use App\Interfaces\Auth\MenuRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class MenuRepository implements MenuRepositoryInterface
{
    public function getPaginated(?string $search, int $limit): LengthAwarePaginator 
    {
        $menu = Menu::query()->select('id','name','parent_id','description','position');
        if($search) {
            $menu->where('name','like',"%{$search}%");
        }

        return $menu->paginate($limit);
    }

    public function store(array $data): Menu 
    {
        return Menu::create($data);
    }

    public function show(int|string $id): Menu 
    {
        return Menu::findOrFail($id);
    }

    public function update(array $data, int|string $id): Menu 
    {
        $menu = Menu::findOrFail($id);
        $menu->update($data);

        return $menu;
    }

    public function destroy(int|string $id): bool 
    {
        return Menu::where('id',$id)->delete();
    }

    public function getMenuByParentId(int|string $parentId): Menu
    {
        return Menu::where('parent_id',$parentId)->first();
    }

}