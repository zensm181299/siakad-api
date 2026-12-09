<?php

namespace App\Http\Controllers\API\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;
use Illuminate\Database\Eloquent\ModelNotFoundException;

use App\Http\Resources\MenuResource;
use App\Services\Auth\MenuService;

class MenuController extends Controller
{
    public function __construct(
        protected MenuService $menuService,
    ) {}

    public function index(Request $request): JsonResponse
    {
        try {
            $menu = $this->menuService->getListMenu(
                $request->query('search'),
                (int) $request->query('limit',10),
            );

            return $this->successResponse(MenuResource::collection($menu), 'Menu berhasil dimuat');
        } catch (\Exception $e) {
            return $this->errorResponse('Menu  gagal dimuat', 500, $e->getMessage());
        }
    }
    
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(),[
            'name' => 'required|string|max:255',
            'parent_id' => 'nullable',
            'description' => 'nullable|string|max:255',
            'position' => 'required',
        ]);

        if($validator->fails()) {
            return $this->errorResponse('Validasi gagal', 402, $validator->errors());
        }

        try {
            $menu = $this->menuService->createMenu($validator->validate());
            return $this->successResponse(New MenuResource($menu), 'Menu berhasil dibuat');
        } catch (\Exception $e) {
            return $this->errorResponse('Menu gagal dibuat', 500, $e->getMessage());
        }
    }
    
    public function show($id): JsonResponse
    {
        try {
            $menu = $this->menuService->getMenuById($id);
            if($menu) {
                return $this->successResponse(new MenuResource($menu), 'Detail menu ditemukan');
            }

            return $this->errorResponse('Detail menu tidak ditemukan',404);
        } catch (ModelNotFoundException $e) {
            return $this->errorResponse('Data role tidak ditemukan', 404);
        } catch (\Exception $e) {
            return $this->errorResponse('Menu gagal dibuat', 500, $e->getMessage());
        }
    }
    
    public function update(Request $request, $id): JsonResponse
    {
        $validator = Validator::make($request->all(),[
            'name' => 'required|string|max:255',
            'parent_id' => 'nullable',
            'description' => 'nullable|string|max:255',
            'position' => 'required',
        ]);

        if($validator->fails()) {
            return $this->errorResponse('Validasi gagal', 402, $validator->errors());
        }

        try {
            $menu = $this->menuService->getMenuById($id);
            if(!$menu) {
                return $this->errorResponse('Detail menu tidak ditemukan',404);
            }

            $parentMenu = $this->menuService->getMenuByParentId($validator['parent_id']);
            if(!$parentMenu) {
                return $this->errorResponse('Parent menu tidak ditemukan',404);
            }

            $this->menuService->updateMenu($validator->validated(), $id);
            return $this->successResponse([],'Menu berhasil di update');

        } catch (ModelNotFoundException $e) {
            return $this->errorResponse($e->getMessage(), 404);
        } catch (\Exception $e) {
            return $this->errorResponse('Menu gagal dibuat', 500, $e->getMessage());
        }
    }

    public function destroy($id): JsonResponse
    {
        try {
            $menu = $this->menuService->getMenuById($id);
            if(!$menu) {
                return $this->errorResponse('Detail menu tidak ditemukan',404);
            }

            $this->menuService->deleteMenu($id);
            return $this->successResponse([],'Menu berhasil di hapus');

        } catch (\Exception $e) {
            return $this->errorResponse('Menu gagal dibuat', 500, $e->getMessage());
        }
    }
}
