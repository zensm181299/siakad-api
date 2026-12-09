<?php

namespace App\Services\Auth;

use App\Models\Auth\Menu;
use App\Interfaces\Auth\MenuRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class MenuService 
{
    public function __construct(
        protected MenuRepositoryInterface $menuRepository,
    ){}

    public function getListMenu(?string $search, int $limit): LengthAwarePaginator 
    {
        return $this->menuRepository->getPaginated($search,$limit);
    }

    public function createMenu(array $data): Menu 
    {
        return $this->menuRepository->store($data);
    }

    public function updateMenu(array $data, int|string $id): Menu 
    {
        return $this->menuRepository->update($data,$id);
    }

    public function getMenuById(int|string $id): Menu 
    {
        return $this->menuRepository->show($id);
    }

    public function deleteMenu(int|string $id): bool 
    {
        return $this->menuRepository->destroy($id);
    }

    public function getMenuByParentId(int|string $parentId): Menu 
    {
        return $this->getMenuByParentId($parentId);
    }
}