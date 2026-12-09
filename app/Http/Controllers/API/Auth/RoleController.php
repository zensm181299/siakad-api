<?php

namespace App\Http\Controllers\API\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;
use Illuminate\Database\Eloquent\ModelNotFoundException;

use App\Http\Resources\RoleResource;
use App\Services\Auth\RoleService;

class RoleController extends Controller
{
    public function __construct(
        protected RoleService $roleService
    ){}

    public function index(Request $request) : JsonResponse
    {
        try {
            $roles = $this->roleService->listRole(
                $request->query('search'),
                (int) $request->query('limit',10)
            );

            return $this->successResponse(
                RoleResource::collection($roles),
                'Data role berhasil dimuat',
            );

        } catch (\Exception $e) {
            return $this->errorResponse('Gagal memuat daftar role', 500, $e->getMessage());
        }
    }

    public function store(Request $request) : JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name'        => 'required|string|max:255',
            'status'      => 'required',
            'description' => 'nullable|string|max:500',
        ]);

        if($validator->fails()) {
            return $this->errorResponse('Validasi gagal', 422, $validator->errors());
        }

        try {
            
            $role = $this->roleService->storeRole($validator->validate());
            $resource = new RoleResource($role);
            return $this->successResponse($resource, 'Role berhasil dibuat');
        } catch (\Exception $e) {
            return $this->errorResponse('Gagal membuat role', 500, $e->getMessage());
        }
    }

    public function show($id) : JsonResponse
    {
        try {

            $role = $this->roleService->detailRole($id);
            $resource = new RoleResource($role);
            
            return $this->successResponse($resource,'Detail role berhasil dimuat');
        }catch (ModelNotFoundException $e) {
            return $this->errorResponse('Data role tidak ditemukan', 404);
        } catch (\Exception $e) {
            return $this->errorResponse('Gagal memuat detail role', 404, $e->getMessage());
        }
    }

    public function update(Request $request, $id) : JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name'        => 'required|string|max:255',
            'status'      => 'required',
            'description' => 'nullable|string|max:500',
        ]);

        if($validator->fails()) {
            return $this->errorResponse('Validasi gagal',422, $validator->errors());
        }

        try {
            $role = $this->roleService->detailRole($id);
            if($role) {
                $role->name = $request->name;
                $role->status = $request->status;
                $role->description = $request->description;
                $role->save();

                return $this->successResponse([], 'Role berhasil di update');
            } 

            return $this->errorResponse('Role tidak ditemukan', 404);
        } catch (\Exception $e) {
            return $this->errorResponse('Gagal melakukan update role', 500, $e->getMessage());
        }
    }

    public function destroy($id) : JsonResponse
    {
        try {
            $role = $this->roleService->detailRole($id);
            if($role) {
                $role->delete();
                return $this->successResponse([],'Role berhasil dihapus');
            }

            return $this->errorResponse('Role tidak ditemukan', 404);
        } catch (\Exception $e) {
            return $this->errorResponse('Gagal melakukan update role', 500, $e->getMessage());
        }
    }
}
