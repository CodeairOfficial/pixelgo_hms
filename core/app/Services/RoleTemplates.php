<?php

namespace App\Services;

use App\Models\Permission;
use App\Models\Role;

/**
 * Group 4: the 11 default staff role templates from the vendor RBAC R&D
 * (§2.3, vendor-rbac-multiproperty-rnd-2026-11-11.md).
 *
 * These are the R&D proposed defaults, used because the user has not yet
 * decided who creates roles, the exact template list, branch isolation or
 * login-as (roadmap §5 items 8-15). Seeding is idempotent and per vendor:
 * roles that already exist for the owner keep their name and get their
 * permissions synced to the template; an owner who customised a template
 * role can re-seed to restore it, or edit it in the roles panel instead.
 *
 * Limits, by design of the permission-code system (see the final report):
 * - Read-only roles (Auditor, and the Accounts withdraw view) cannot be
 *   expressed: the codes grant whole areas, not read vs write. The API
 *   staff-permission middleware enforces the area; a future step is
 *   needed for read-only enforcement.
 * - "Own outlet only" / "own tasks only" is enforced by outlet scoping
 *   (Owner::authorisedOutletIds) and assignment scoping, not by codes.
 */
class RoleTemplates
{
    /** New code Group 4 seeds for the guest-service-request endpoints. */
    public const GUEST_REQUESTS_CODE = 'owner.guest.requests.*';

    /**
     * Role name => permission codes, from the R&D matrix (§2.3).
     * 'owner.*' is the whole system; every other entry lists the areas
     * that role may work in.
     */
    public const TEMPLATES = [
        'Owner' => ['owner.*'],

        'Property Manager' => [
            'owner.dashboard',
            'owner.booking.*', 'owner.manage.booking.*', 'owner.book.room.*',
            'owner.cancel.booking.*', 'owner.bookings.*', 'owner.request.booking.*',
            'owner.hotel.setting.*', 'owner.hotels.*', 'owner.hotel.room.*',
            'owner.hotel.room.type.*', 'owner.hotel.extra_services.*',
            'owner.rooms.*', 'owner.room.types.*', 'owner.resort.*',
            'owner.restaurant.*', 'owner.bar.*', 'owner.banquet.*',
            'owner.housekeeping.*', 'owner.cleaning.*', 'owner.maintenance.*',
            'owner.pricing.*', 'owner.discount.*',
            'owner.report.*', 'owner.chart.*',
            'owner.payment.*', 'owner.deposit.*',
            'owner.domain.*', 'owner.theme.*',
            'owner.profile*', 'owner.password*',
            'owner.staff.*', self::GUEST_REQUESTS_CODE,
            // Deliberately excluded: owner.roles.* (role management is
            // owner-only) and owner.withdraw.* (money out).
        ],

        'Branch Manager' => [
            'owner.dashboard',
            'owner.booking.*', 'owner.manage.booking.*', 'owner.book.room.*',
            'owner.bookings.*', 'owner.request.booking.*',
            'owner.restaurant.pos.*', 'owner.restaurant.order.*',
            'owner.restaurant.kitchen.*', 'owner.bar.*',
            'owner.housekeeping.*', 'owner.cleaning.*', 'owner.maintenance.*',
            'owner.report.*', 'owner.chart.*',
            self::GUEST_REQUESTS_CODE,
            // Deliberately excluded: refunds/cancel, pricing, roles,
            // withdraw, staff management.
        ],

        'Front Desk' => [
            'owner.dashboard',
            'owner.booking.*', 'owner.manage.booking.*', 'owner.book.room.*',
            'owner.bookings.*', 'owner.request.booking.*',
            'owner.payment.*', 'owner.deposit.*',
            self::GUEST_REQUESTS_CODE,
        ],

        'Housekeeping Lead' => [
            'owner.dashboard',
            'owner.housekeeping.*', 'owner.cleaning.*', 'owner.maintenance.*',
        ],

        'Housekeeper' => [
            'owner.dashboard',
            'owner.housekeeping.*',
        ],

        'Kitchen / Chef' => [
            'owner.dashboard',
            'owner.restaurant.kitchen.*',
        ],

        'Bar Operator' => [
            'owner.dashboard',
            'owner.bar.*', 'owner.restaurant.pos.*',
        ],

        'Restaurant POS / Waiter' => [
            'owner.dashboard',
            'owner.restaurant.pos.*', 'owner.restaurant.order.*',
        ],

        'Accounts' => [
            'owner.dashboard',
            'owner.report.*', 'owner.chart.*',
            'owner.payment.*', 'owner.deposit.*', 'owner.withdraw.*',
        ],

        'Auditor' => [
            'owner.dashboard',
            'owner.report.*', 'owner.chart.*',
            'owner.booking.*', 'owner.manage.booking.*', 'owner.bookings.*',
            'owner.payment.*', 'owner.restaurant.*',
            'owner.housekeeping.*', 'owner.bar.*', 'owner.banquet.*',
            self::GUEST_REQUESTS_CODE,
            // shortcut: read-only is NOT enforceable by these codes; the
            // Auditor template grants the areas, and write blocking for
            // auditors is a follow-up (Stage 2 vendor Phase 2).
        ],
    ];

    /** Make sure every code the templates reference exists. */
    public static function ensureCodes(): void
    {
        // Direct property assignment, not firstOrCreate: the Permission
        // model has no $fillable, so mass assignment throws.
        $code = Permission::where('code', self::GUEST_REQUESTS_CODE)->first();
        if (!$code) {
            $code = new Permission();
            $code->code = self::GUEST_REQUESTS_CODE;
            $code->name = 'Guest Requests';
            $code->group = 'Bookings';
            $code->save();
        }
    }

    /**
     * Seed (or re-sync) the 11 template roles for one vendor.
     * Returns ['created' => [names], 'updated' => [names]].
     */
    public static function seedForOwner(int $ownerId): array
    {
        self::ensureCodes();

        $created = [];
        $updated = [];

        foreach (self::TEMPLATES as $name => $codes) {
            $role = Role::updateOrCreate(
                ['owner_id' => $ownerId, 'name' => $name],
                []
            );
            $wasNew = $role->wasRecentlyCreated;

            $permissionIds = Permission::whereIn('code', $codes)->pluck('id')->all();
            $role->permissions()->sync($permissionIds);
            Role::clearPermissionCache($role);

            if ($wasNew) {
                $created[] = $name;
            } else {
                $updated[] = $name;
            }
        }

        return ['created' => $created, 'updated' => $updated];
    }
}
