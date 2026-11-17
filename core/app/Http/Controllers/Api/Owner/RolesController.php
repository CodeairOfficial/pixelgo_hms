<?php

namespace App\Http\Controllers\Api\Owner;

use App\Http\Controllers\Controller;
use App\Models\Permission;
use App\Models\Role;
use App\Services\RoleTemplates;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class RolesController extends Controller
{

    public function index()
    {
        try {
            $col = DB::select('SHOW COLUMNS FROM `roles` LIKE "id"');
            $isAuto = false;
            if ($col && isset($col[0]->Extra)) { $isAuto = str_contains(strtolower($col[0]->Extra), 'auto_increment'); }
            if (!$isAuto) {
                $zeros = DB::table('roles')->where('id', 0)->get();
                $max   = (int) (DB::table('roles')->max('id') ?? 0);
                foreach ($zeros as $row) {
                    $max++;
                    DB::table('roles')->where('id', 0)->where('name', $row->name)->update(['id' => $max]);
                }
                try { DB::statement('ALTER TABLE `roles` MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT'); } catch (\Throwable $e) {}
                $max = (int) (DB::table('roles')->max('id') ?? 0);
                try { DB::statement('ALTER TABLE `roles` AUTO_INCREMENT = '.($max + 1)); } catch (\Throwable $e) {}
            }
        } catch (\Throwable $e) {}

        // Group 10: the roles screen reads permissions_count per role;
        // without withCount the key was absent and every role showed no
        // permission count.
        $roles = Role::currentOwner()->withCount('permissions')->get();
        if (!Role::currentOwner()->where('name', 'Restaurant Manager')->exists()) {
            $role = Role::updateOrCreate(
                ['name' => 'Restaurant Manager', 'owner_id' => getOwnerParentId()],
                []
            );
            if (!$role->id || $role->id <= 0) {
                try { \Illuminate\Support\Facades\DB::statement('ALTER TABLE `roles` MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT'); } catch (\Throwable $e) {}
                $nextId = (int) (DB::table('roles')->max('id') ?? 0) + 1;
                $role->id = $nextId > 0 ? $nextId : 1;
                $role->save();
            }
            $permissionIds = collect(['owner.restaurant.%'])->flatMap(function ($pattern) {
                $like = str_replace('*', '%', $pattern);
                return Permission::where('code', 'like', $like)->pluck('id');
            })->unique()->values();
            try {
                $role->permissions()->sync($permissionIds);
                Role::clearPermissionCache($role);
            } catch (\Illuminate\Database\QueryException $qe) {
                if (str_contains($qe->getMessage(), "Duplicate entry '0' for key 'PRIMARY'")) {
                    $nextId = (int) (DB::table('roles')->max('id') ?? 0) + 1;
                    $role->id = $nextId > 0 ? $nextId : 1;
                    $role->save();
                    $role->permissions()->sync($permissionIds);
                    Role::clearPermissionCache($role);
                } else { throw $qe; }
            }
            $roles = Role::currentOwner()->withCount('permissions')->get();
        }
        
        
        return responseSuccess('success', ['Data fetched successfully'], ['roles' => $roles]);
    }

    public function add()
    {
        
        $permissionGroups = Permission::all()->groupBy('group');
        return responseSuccess('success', ['Data fetched successfully'], ['permissionGroups' => $permissionGroups]);
    }

    public function edit($id)
    {
        
        $role             = Role::currentOwner()->with('permissions')->findOrFail($id);
        $permissions      = $role->permissions->pluck('pivot.permission_id');
        $permissionGroups = Permission::all()->groupBy('group');
        return responseSuccess('success', ['Data fetched successfully'], ['permissionGroups' => $permissionGroups, 'role' => $role, 'permissions' => $permissions]);
    }

    public function save(Request $request, $id = 0)
    {
        $ownerId = getOwnerParentId();
        $request->validate([
            'name' => [
                'required',
                'string',
                \Illuminate\Validation\Rule::unique('roles')->where(function ($query) use ($ownerId) {
                    return $query->where('owner_id', $ownerId);
                })->ignore($id),
            ],
            'permissions'   => 'nullable|array',
            'permissions.*' => 'required|integer',
        ]);

        if (!$id) {
            $role = new Role();
            $role->owner_id = getOwnerParentId();
            $notification = 'New role added successfully';
        } else {
            $role = Role::currentOwner()->findOrFail($id);
            $notification = 'New role updated successfully';
        }
        
        $role->name = $request->name;
        $role->save();

        $role->permissions()->sync($request->permissions);
        Role::clearPermissionCache($role);

        // B4: role changes are audited (actor, outlet, time).
        \App\Services\AuditLogger::log($id ? 'role_updated' : 'role_created', [
            'entity_type' => 'role',
            'entity_id' => $role->id,
            'details' => ['role_name' => $role->name, 'permission_ids' => $request->permissions ?? []],
        ]);

        return responseSuccess('success', [$notification]);
    }

    /**
     * Group 4: seed the 11 default role templates (vendor RBAC R&D §2.3)
     * for this vendor. Idempotent: existing template roles are re-synced
     * to the template permissions. Main owner only (the owner.api
     * middleware on this group enforces that).
     */
    public function seedTemplates()
    {
        $result = RoleTemplates::seedForOwner(getOwnerParentId());
        return responseSuccess('success', ['Role templates seeded successfully'], $result);
    }

    public function delete($id)
    {
        $role = Role::currentOwner()->findOrFail($id);
        $role->permissions()->detach();
        Role::clearPermissionCache($role);
        $role->delete();

        // B4: role deletions are audited.
        \App\Services\AuditLogger::log('role_deleted', [
            'entity_type' => 'role',
            'entity_id' => $id,
            'details' => ['role_name' => $role->name],
        ]);

        return responseSuccess('success', ['Role deleted successfully']);
    }
}
