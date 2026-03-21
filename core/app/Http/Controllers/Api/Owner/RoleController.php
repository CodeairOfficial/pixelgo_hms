<?php

namespace App\Http\Controllers\Api\Owner;

use App\Http\Controllers\Controller;
use App\Models\Permission;
use App\Models\Role;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    public function index()
    {
        $owner = auth()->user();
        $ownerId = $owner->parent_id > 0 ? $owner->parent_id : $owner->id;

        $roles = Role::where('owner_id', $ownerId)
            ->with('permissions')
            ->orderBy('id', 'desc')
            ->get();

        return responseSuccess('roles_data', ['Roles fetched successfully'], [
            'roles' => $roles
        ]);
    }

    public function store(Request $request)
    {
        $owner = auth()->user();
        $ownerId = $owner->parent_id > 0 ? $owner->parent_id : $owner->id;

        $request->validate([
            'name' => 'required|string|max:40',
            'permissions' => 'nullable|array',
        ]);

        $role = new Role();
        $role->name = $request->name;
        $role->owner_id = $ownerId;
        $role->save();

        if ($request->permissions) {
            $role->permissions()->sync($request->permissions);
        }

        return responseSuccess('role_saved', ['Role created successfully'], [
            'role' => $role->load('permissions')
        ]);
    }

    public function show($id)
    {
        $owner = auth()->user();
        $ownerId = $owner->parent_id > 0 ? $owner->parent_id : $owner->id;

        $role = Role::where('id', $id)->where('owner_id', $ownerId)->with('permissions')->first();

        if (!$role) {
            return responseError('role_not_found', ['Role not found'], 404);
        }

        return responseSuccess('role_details', ['Role fetched successfully'], [
            'role' => $role
        ]);
    }

    public function update(Request $request, $id)
    {
        $owner = auth()->user();
        $ownerId = $owner->parent_id > 0 ? $owner->parent_id : $owner->id;

        $request->validate([
            'name' => 'required|string|max:40',
            'permissions' => 'nullable|array',
        ]);

        $role = Role::where('id', $id)->where('owner_id', $ownerId)->first();

        if (!$role) {
            return responseError('role_not_found', ['Role not found'], 404);
        }

        $role->name = $request->name;
        $role->save();

        if ($request->has('permissions')) {
            $role->permissions()->sync($request->permissions);
        }

        return responseSuccess('role_updated', ['Role updated successfully'], [
            'role' => $role->load('permissions')
        ]);
    }

    public function destroy($id)
    {
        $owner = auth()->user();
        $ownerId = $owner->parent_id > 0 ? $owner->parent_id : $owner->id;

        $role = Role::where('id', $id)->where('owner_id', $ownerId)->first();

        if (!$role) {
            return responseError('role_not_found', ['Role not found'], 404);
        }

        $role->permissions()->detach();
        $role->delete();

        return responseSuccess('role_deleted', ['Role deleted successfully']);
    }

    public function permissions()
    {
        $permissions = Permission::orderBy('name')->get();

        return responseSuccess('permissions_data', ['Permissions fetched successfully'], [
            'permissions' => $permissions
        ]);
    }
}
