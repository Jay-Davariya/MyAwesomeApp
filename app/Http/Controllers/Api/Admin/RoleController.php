<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreRoleRequest;
use App\Http\Requests\Admin\UpdateRoleRequest;
use App\Http\Resources\Admin\RoleResource;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    use ApiResponse;
    /**
     * Create a new controller instance.
     */
    public function __construct()
    {
        $this->authorizeResource(Role::class);
    }

    public function index()
    {
        $roles = Role::with('permissions')
            ->withCount(['users', 'permissions'])
            ->orderBy('name')
            ->get();

        return $this->successResponse(RoleResource::collection($roles));
    }

    public function store(StoreRoleRequest $request)
    {
        $role = Role::create(['name' => $request->name, 'guard_name' => 'web']);

        if ($request->filled('permissions')) {
            $role->syncPermissions($request->permissions);
        }

        return $this->successResponse(
            new RoleResource($role->load('permissions')),
            __('Role created successfully.'),
            Response::HTTP_CREATED
        );
    }

    public function show(Role $role)
    {

        return $this->successResponse(
            new RoleResource($role->load(['permissions'])->loadCount(['users', 'permissions']))
        );
    }

    public function update(UpdateRoleRequest $request, Role $role)
    {
        if ($role->name === 'super-admin') {
            return $this->errorResponse(__('Protected role cannot be modified.'), Response::HTTP_FORBIDDEN);
        }

        $role->update(['name' => $request->name]);

        if ($request->has('permissions')) {
            $role->syncPermissions($request->permissions);
        }

        return $this->successResponse(
            new RoleResource($role->load('permissions')),
            __('Role updated successfully.')
        );
    }

    public function destroy(Role $role)
    {

        if (in_array($role->name, ['super-admin', 'admin'])) {
            return $this->errorResponse(__('Core structural roles cannot be deleted.'), Response::HTTP_FORBIDDEN);
        }

        $role->delete();

        return $this->successResponse(null, __('Role deleted safely.'), Response::HTTP_NO_CONTENT);
    }
}
