<?php

namespace App\Models;

use App\Models\Permission;
use App\Traits\CurrentOwner;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Role extends Model
{
    use CurrentOwner;

    protected $fillable = ['name', 'owner_id'];

    public function permissions()
    {
        return $this->belongsToMany(Permission::class);
    }

    public static function hasPermission($code = null)
    {
        $owner = authOwner();
        if ($owner->parent_id == 0) {
            return true;
        }

        if (!$owner->role) {
            return false;
        }

        $roleName        = $owner->role->name;
        $permissionCache = self::formattedPermissionName($roleName, $owner->parent_id);
        $permissions     = Cache::get($permissionCache);

        if (!$permissions) {
            $permissions = $owner->role->permissions->pluck('code')->toArray();
            Cache::put($permissionCache, $permissions);
        }

        if (is_array($code)) {

            $permissionsInString = implode(', ', $permissions);
            $codesInString       = implode(', ', $code);

            if (str_contains($codesInString, '*')) {
                foreach ($code as $route) {
                    $route = str_replace('*', '', $route);
                    if (str_contains($permissionsInString, $route)) {
                        return true;
                    }
                }
            }

            if (empty(array_intersect($code, $permissions))) {
                return false;
            }
            return true;
        }


        $allPermissions = Cache::get('AllPermissions');
        if (!$allPermissions) {
            $allPermissions = Permission::select('code')->get()->pluck('code')->toArray();
            Cache::put('AllPermissions', $allPermissions);
        }

        $routeName = $code ?? request()->route()->getName();
        
        $isManagedRoute = false;
        
        // Check against all permissions in DB to see if this route is managed by any wildcard
        foreach ($allPermissions as $perm) {
            if (\Illuminate\Support\Str::is($perm, $routeName)) {
                $isManagedRoute = true;
                break;
            }
        }

        // If it's a managed route, check if the user has it in their assigned permissions
        if ($isManagedRoute) {
            $hasAssignedPermission = false;
            foreach ($permissions as $userPerm) {
                if (\Illuminate\Support\Str::is($userPerm, $routeName)) {
                    $hasAssignedPermission = true;
                    break;
                }
            }
            if (!$hasAssignedPermission) {
                return false;
            }
        }

        return true;
    }

    protected static function boot()
    {
        parent::boot();
        $owner = authOwner();
        if ((!app()->runningInConsole() || !app()->runningUnitTests()) && $owner) {
            $roles = static::get()->map(function ($role) use ($owner) {

                $ownerId = $owner->parent_id > 0 ? $owner->parent_id : $owner->id;
                return self::formattedPermissionName($role->name, $ownerId);
            })->toArray();

            static::saved(function () use ($roles) {
                foreach ($roles as $value) {
                    \Cache::forget($value);
                }
            });
        }
    }

    private static function formattedPermissionName($role, $uid)
    {
        $role = str_replace(" ", '_', strtolower($role));
        return $role . '_permission_' . $uid;
    }
}
