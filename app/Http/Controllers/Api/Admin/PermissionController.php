<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StorePermissionRequest;
use App\Http\Requests\Admin\UpdatePermissionRequest;
use App\Http\Resources\Admin\PermissionResource;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Spatie\Permission\Models\Permission;
class PermissionController extends Controller
{
    use ApiResponse;
    /**
     * Create a new controller instance.
     */
    public function __construct()
    {
        $this->authorizeResource(Permission::class);
    }

    public function index()
    {
        $permissions = Permission::withCount('roles')
            ->orderBy('name')
            ->get();

        return $this->successResponse(PermissionResource::collection($permissions));
    }

    public function store(StorePermissionRequest $request)
    {
        $permission = Permission::create([
            'name'       => $request->name,
            'guard_name' => 'web',
        ]);

        return $this->successResponse(
            new PermissionResource($permission),
            __('Permission registered successfully.'),
            Response::HTTP_CREATED
        );
    }

    public function show(Permission $permission)
    {

        return $this->successResponse(
            new PermissionResource($permission->loadCount('roles'))
        );
    }

    public function update(UpdatePermissionRequest $request, Permission $permission)
    {
        $permission->update(['name' => $request->name]);

        return $this->successResponse(
            new PermissionResource($permission),
            __('Permission name updated.')
        );
    }

    public function destroy(Permission $permission)
    {

        $permission->delete();

        return $this->successResponse(null, __('Permission removed from registry.'), Response::HTTP_NO_CONTENT);
    }
}
