<?php

namespace App\Models;

use App\Models\Permission;
use App\Traits\CurrentOwner;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class Role extends Model
{
    use CurrentOwner;

    protected $fillable = ['name', 'owner_id'];

    /** Phase 2: Dot-notation permission aliases for backward compatibility with wildcard patterns */
    public static array $codeAliases = [
        'bookings.view' => ['owner.booking.*', 'owner.bookings.*', 'owner.manage.booking.*'],
        'bookings.create' => ['owner.book.room.*', 'owner.booking.*'],
        'bookings.edit' => ['owner.manage.booking.*', 'owner.booking.*'],
        'bookings.checkin_checkout' => ['owner.manage.booking.*', 'owner.booking.*'],
        'bookings.refund_void' => ['owner.cancel.booking.*'],
        'guest_requests.manage' => ['owner.guest.requests.*'],
        'guest_requests.view' => ['owner.guest.requests.*'],
        'pos.view' => ['owner.restaurant.pos.*', 'owner.restaurant.*'],
        'pos.sell' => ['owner.restaurant.pos.*', 'owner.restaurant.order.*', 'owner.restaurant.*'],
        'pos.void' => ['owner.restaurant.order.*', 'owner.restaurant.*'],
        'kds.view' => ['owner.restaurant.kitchen.*', 'owner.restaurant.*'],
        'kds.update' => ['owner.restaurant.kitchen.*', 'owner.restaurant.*'],
        'menu.manage' => ['owner.restaurant.menu.*', 'owner.restaurant.*'],
        'inventory.manage' => ['owner.restaurant.inventory.*', 'owner.restaurant.*'],
        'bar.view' => ['owner.bar.*'],
        'bar.sell' => ['owner.bar.*', 'owner.restaurant.pos.*'],
        'bar.excise' => ['owner.bar.*'],
        'housekeeping.view' => ['owner.housekeeping.*', 'owner.cleaning.*'],
        'housekeeping.manage' => ['owner.housekeeping.*', 'owner.cleaning.*'],
        'housekeeping.own_tasks' => ['owner.housekeeping.*'],
        'maintenance.view' => ['owner.maintenance.*'],
        'maintenance.manage' => ['owner.maintenance.*'],
        'pricing.view' => ['owner.pricing.*', 'owner.discount.*'],
        'pricing.edit' => ['owner.pricing.*', 'owner.discount.*'],
        'reports.view' => ['owner.report.*', 'owner.chart.*'],
        'reports.gst' => ['owner.report.*'],
        'hrm.view' => ['owner.staff.*'],
        'hrm.manage' => ['owner.staff.*'],
        'hrm.payroll' => ['owner.staff.*'],
        'roles.manage' => ['owner.roles.*'],
        'team.manage' => ['owner.staff.*'],
        'settings.view' => ['owner.hotel.setting.*', 'owner.domain.*', 'owner.theme.*'],
        'settings.edit' => ['owner.hotel.setting.*', 'owner.domain.*', 'owner.theme.*'],
        'finance.view' => ['owner.payment.*', 'owner.deposit.*'],
        'finance.withdraw' => ['owner.withdraw.*'],
        'website.manage' => ['owner.theme.*', 'owner.domain.*'],
        'audit.view' => ['owner.report.*'],
    ];

    public function permissions()
    {
        return $this->belongsToMany(Permission::class);
    }

    /**
     * Does the current owner (or staff member) hold this permission?
     *
     * Group 4 rewrite. Two calling modes:
     * - Explicit code ($code given, string or array): strict deny-by-default.
     *   Granted only when one of the role's permission patterns matches the
     *   requested code via Str::is. An unknown code can never be granted, and
     *   a role with no permissions grants nothing. This is the mode the API
     *   staff-permission middleware uses.
     * - Route mode ($code null): the current web-panel route name is checked.
     *   Routes outside the permission system stay allowed (the panel's
     *   long-standing behaviour); managed routes require a matching assigned
     *   permission. Route mode is unchanged apart from the null guards and
     *   the fixed cache key (below).
     *
     * Cache: the old key omitted the checked code, so the first result for a
     * role was returned for every later code. The key now includes a
     * per-role version plus the code, and expires after one day as a safety
     * net. Call Role::clearPermissionCache($role) after any pivot sync.
     */
    public static function hasPermission($code = null)
    {
        $owner = authOwner();

        // Null guard: no authenticated owner at all (e.g. a bare call
        // outside auth middleware) is denied, never a fatal.
        if (!$owner) {
            return false;
        }

        // A main owner (parent_id 0) holds every permission.
        if ($owner->parent_id == 0) {
            return true;
        }

        $explicit = $code !== null;
        $role = $owner->role;

        // A staff member with no role (or a role deleted under them) holds
        // nothing on the explicit path. In route mode keep the panel usable
        // instead of looping the permission redirect (this used to fatal).
        if (!$role) {
            return $explicit ? false : true;
        }

        $codes = $explicit ? (is_array($code) ? $code : [$code]) : [];
        $routeName = $explicit ? null : (request()->route()?->getName());

        $cacheKey = 'permission.' . $role->owner_id . '.' . $role->id
            . '.v' . (int) Cache::get(self::permissionVersionKey($role), 0)
            . '.' . md5($explicit ? json_encode($codes) : 'route:' . (string) $routeName);

        $cached = Cache::get($cacheKey);
        if ($cached !== null) {
            return (bool) $cached;
        }

        $result = self::checkPermission($role, $explicit, $codes, $routeName);
        Cache::put($cacheKey, $result, 86400);

        return $result;
    }

    protected static function checkPermission(Role $role, bool $explicit, array $codes, ?string $routeName): bool
    {
        $patterns = $role->permissions->pluck('code')->all();

        // An empty role grants nothing on the explicit path. In route mode
        // keep the panel's historical fail-open for unassigned roles.
        if (empty($patterns)) {
            return $explicit ? false : true;
        }

        if ($explicit) {
            // Strict deny-by-default: granted only when a held pattern
            // matches a requested code (proper wildcard semantics, so
            // 'owner.*' covers 'owner.housekeeping.*' and 'owner.profile*'
            // covers 'owner.profile', but 'owner.booking.*' does not cover
            // 'owner.housekeeping.*').
            foreach ($codes as $wanted) {
                foreach ($patterns as $pattern) {
                    if (Str::is($pattern, (string) $wanted)) {
                        return true;
                    }
                }

                // Phase 2: Dot-notation alias resolution
                if (isset(self::$codeAliases[$wanted])) {
                    foreach (self::$codeAliases[$wanted] as $aliasPattern) {
                        foreach ($patterns as $pattern) {
                            if (Str::is($pattern, (string) $aliasPattern) || Str::is($aliasPattern, (string) $pattern)) {
                                return true;
                            }
                        }
                    }
                }
            }
            return false;
        }

        if (!$routeName) {
            return true;
        }

        // Route mode: is this route managed by the permission system at all?
        $allPermissions = Cache::get('AllPermissions');
        if (!$allPermissions) {
            $allPermissions = Permission::select('code')->get()->pluck('code')->toArray();
            Cache::put('AllPermissions', $allPermissions);
        }

        $isManagedRoute = false;
        foreach ($allPermissions as $perm) {
            if (Str::is($perm, $routeName)) {
                $isManagedRoute = true;
                break;
            }
        }

        // Unmanaged routes stay allowed (web-panel behaviour). Managed
        // routes need a matching assigned permission.
        if (!$isManagedRoute) {
            return true;
        }

        foreach ($patterns as $pattern) {
            if (Str::is($pattern, $routeName)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Invalidate every cached permission result for a role. Call after any
     * role_permission pivot sync/detach (the old boot hook only ran on Role
     * save and never on pivot changes, so edited roles kept stale grants).
     */
    public static function clearPermissionCache(Role $role): void
    {
        Cache::forever(self::permissionVersionKey($role), (int) Cache::get(self::permissionVersionKey($role), 0) + 1);
    }

    protected static function permissionVersionKey(Role $role): string
    {
        return 'permission.version.' . $role->owner_id . '.' . $role->id;
    }

    protected static function boot()
    {
        parent::boot();

        // A role save (rename included) invalidates its cached grants. Pivot
        // syncs do not fire model events, so the Roles controllers call
        // clearPermissionCache() explicitly after sync/detach.
        static::saved(function (Role $role) {
            self::clearPermissionCache($role);
        });

        static::deleted(function (Role $role) {
            self::clearPermissionCache($role);
        });
    }
}
