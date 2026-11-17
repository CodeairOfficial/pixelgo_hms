<?php

namespace App\Services;

use App\Models\Permission;
use App\Models\Role;

/**
 * Phase 2: The 11 default staff role templates from vendor RBAC R&D
 * (§2.3, vendor-rbac-multiproperty-rnd-2026-11-11.md).
 *
 * Seeded idempotently per vendor:
 * Roles that already exist for the owner keep their name and have their
 * permissions synchronized with the template.
 */
class RoleTemplates
{
    /** Code for guest service requests */
    public const GUEST_REQUESTS_CODE = 'owner.guest.requests.*';

    /**
     * Standard modern dot-notation permissions
     */
    public static array $STANDARD_PERMISSIONS = [
        // Bookings & Front Desk
        ['code' => 'bookings.view', 'name' => 'View Bookings & Calendar', 'group' => 'Bookings'],
        ['code' => 'bookings.create', 'name' => 'Create New Bookings', 'group' => 'Bookings'],
        ['code' => 'bookings.edit', 'name' => 'Edit & Manage Bookings', 'group' => 'Bookings'],
        ['code' => 'bookings.checkin_checkout', 'name' => 'Check-in & Check-out Guests', 'group' => 'Bookings'],
        ['code' => 'bookings.refund_void', 'name' => 'Refund & Cancel Bookings', 'group' => 'Bookings'],
        ['code' => 'guest_requests.manage', 'name' => 'Manage Guest Service Requests', 'group' => 'Bookings'],
        ['code' => 'guest_requests.view', 'name' => 'View Guest Service Requests', 'group' => 'Bookings'],

        // Restaurant POS & Dining
        ['code' => 'pos.view', 'name' => 'Access Restaurant POS Terminal', 'group' => 'Restaurant & POS'],
        ['code' => 'pos.sell', 'name' => 'Create & Fire Orders / KOT', 'group' => 'Restaurant & POS'],
        ['code' => 'pos.void', 'name' => 'Void & Discount Orders', 'group' => 'Restaurant & POS'],
        ['code' => 'kds.view', 'name' => 'Access Kitchen Display System (KDS)', 'group' => 'Restaurant & POS'],
        ['code' => 'kds.update', 'name' => 'Update Kitchen Order Status', 'group' => 'Restaurant & POS'],
        ['code' => 'menu.manage', 'name' => 'Manage Menus & Items', 'group' => 'Restaurant & POS'],
        ['code' => 'inventory.manage', 'name' => 'Manage Restaurant Inventory', 'group' => 'Restaurant & POS'],

        // Bar & Lounge
        ['code' => 'bar.view', 'name' => 'Access Bar Terminal', 'group' => 'Bar & Lounge'],
        ['code' => 'bar.sell', 'name' => 'Create Bar Orders & Billing', 'group' => 'Bar & Lounge'],
        ['code' => 'bar.excise', 'name' => 'Manage Bar Liquor Inventory & Register', 'group' => 'Bar & Lounge'],

        // Housekeeping & Operations
        ['code' => 'housekeeping.view', 'name' => 'View Housekeeping Tasks & Rooms', 'group' => 'Housekeeping & Maintenance'],
        ['code' => 'housekeeping.manage', 'name' => 'Assign & Supervise Housekeeping', 'group' => 'Housekeeping & Maintenance'],
        ['code' => 'housekeeping.own_tasks', 'name' => 'Update Assigned Housekeeping Tasks', 'group' => 'Housekeeping & Maintenance'],
        ['code' => 'maintenance.view', 'name' => 'View Maintenance Tickets', 'group' => 'Housekeeping & Maintenance'],
        ['code' => 'maintenance.manage', 'name' => 'Create & Resolve Maintenance Tickets', 'group' => 'Housekeeping & Maintenance'],

        // Pricing & Rates
        ['code' => 'pricing.view', 'name' => 'View Pricing & Special Rates', 'group' => 'Pricing & Rates'],
        ['code' => 'pricing.edit', 'name' => 'Configure Rates & Discounts', 'group' => 'Pricing & Rates'],

        // Reports & Analytics
        ['code' => 'reports.view', 'name' => 'View Operational & Analytics Reports', 'group' => 'Reports & Analytics'],
        ['code' => 'reports.gst', 'name' => 'View & Export GST Tax Reports', 'group' => 'Reports & Analytics'],

        // HRM & Staff
        ['code' => 'hrm.view', 'name' => 'View Staff & Attendance', 'group' => 'HRM & Team'],
        ['code' => 'hrm.manage', 'name' => 'Manage Staff & Shifts', 'group' => 'HRM & Team'],
        ['code' => 'hrm.payroll', 'name' => 'Manage Staff Payroll', 'group' => 'HRM & Team'],
        ['code' => 'roles.manage', 'name' => 'Manage Roles & Permissions', 'group' => 'HRM & Team'],
        ['code' => 'team.manage', 'name' => 'Invite & Manage Team Members', 'group' => 'HRM & Team'],

        // Finance & Settings
        ['code' => 'finance.view', 'name' => 'View Payments & Transactions', 'group' => 'Finance & Accounting'],
        ['code' => 'finance.withdraw', 'name' => 'Request & Manage Withdrawals', 'group' => 'Finance & Accounting'],
        ['code' => 'settings.view', 'name' => 'View Hotel & System Settings', 'group' => 'System & Settings'],
        ['code' => 'settings.edit', 'name' => 'Configure Gateways & Settings', 'group' => 'System & Settings'],
        ['code' => 'website.manage', 'name' => 'Manage Website & Theme', 'group' => 'System & Settings'],
        ['code' => 'audit.view', 'name' => 'View Audit & System Logs', 'group' => 'System & Settings'],
    ];

    /**
     * Role name => permission codes, from the R&D matrix (§2.3).
     */
    public const TEMPLATES = [
        'Owner' => ['owner.*', '*'],

        'Property Manager' => [
            'owner.dashboard',
            'owner.booking.*', 'owner.manage.booking.*', 'owner.book.room.*',
            'owner.cancel.booking.*', 'owner.bookings.*', 'owner.request.booking.*',
            'bookings.view', 'bookings.create', 'bookings.edit', 'bookings.checkin_checkout', 'bookings.refund_void',
            'owner.hotel.setting.*', 'owner.hotels.*', 'owner.hotel.room.*',
            'owner.hotel.room.type.*', 'owner.hotel.extra_services.*',
            'owner.rooms.*', 'owner.room.types.*', 'owner.resort.*',
            'owner.restaurant.*', 'owner.bar.*', 'owner.banquet.*',
            'pos.view', 'pos.sell', 'pos.void', 'kds.view', 'kds.update', 'menu.manage', 'inventory.manage',
            'bar.view', 'bar.sell', 'bar.excise',
            'owner.housekeeping.*', 'owner.cleaning.*', 'owner.maintenance.*',
            'housekeeping.view', 'housekeeping.manage', 'maintenance.view', 'maintenance.manage',
            'owner.pricing.*', 'owner.discount.*', 'pricing.view', 'pricing.edit',
            'owner.report.*', 'owner.chart.*', 'reports.view', 'reports.gst',
            'owner.payment.*', 'owner.deposit.*', 'finance.view',
            'owner.domain.*', 'owner.theme.*',
            'owner.profile*', 'owner.password*',
            'settings.view', 'settings.edit', 'website.manage', 'audit.view',
            'owner.staff.*', 'hrm.view', 'hrm.manage', 'team.manage',
            self::GUEST_REQUESTS_CODE, 'guest_requests.manage', 'guest_requests.view',
        ],

        'Branch Manager' => [
            'owner.dashboard',
            'owner.booking.*', 'owner.manage.booking.*', 'owner.book.room.*',
            'owner.bookings.*', 'owner.request.booking.*',
            'bookings.view', 'bookings.create', 'bookings.edit', 'bookings.checkin_checkout',
            'owner.restaurant.pos.*', 'owner.restaurant.order.*',
            'owner.restaurant.kitchen.*', 'owner.bar.*',
            'pos.view', 'pos.sell', 'kds.view', 'bar.view', 'bar.sell',
            'owner.housekeeping.*', 'owner.cleaning.*', 'owner.maintenance.*',
            'housekeeping.view', 'housekeeping.manage', 'maintenance.view',
            'owner.report.*', 'owner.chart.*', 'reports.view',
            'hrm.view',
            self::GUEST_REQUESTS_CODE, 'guest_requests.manage', 'guest_requests.view',
        ],

        'Front Desk' => [
            'owner.dashboard',
            'owner.booking.*', 'owner.manage.booking.*', 'owner.book.room.*',
            'owner.bookings.*', 'owner.request.booking.*',
            'bookings.view', 'bookings.create', 'bookings.edit', 'bookings.checkin_checkout',
            'owner.payment.*', 'owner.deposit.*', 'finance.view',
            'housekeeping.view',
            self::GUEST_REQUESTS_CODE, 'guest_requests.manage', 'guest_requests.view',
        ],

        'Housekeeping Lead' => [
            'owner.dashboard',
            'owner.housekeeping.*', 'owner.cleaning.*', 'owner.maintenance.*',
            'housekeeping.view', 'housekeeping.manage', 'maintenance.view', 'maintenance.manage',
            self::GUEST_REQUESTS_CODE, 'guest_requests.view',
        ],

        'Housekeeper' => [
            'owner.dashboard',
            'owner.housekeeping.*',
            'housekeeping.view', 'housekeeping.own_tasks', 'maintenance.view',
        ],

        'Kitchen / Chef' => [
            'owner.dashboard',
            'owner.restaurant.kitchen.*',
            'kds.view', 'kds.update', 'pos.view', 'menu.manage',
        ],

        'Bar Operator' => [
            'owner.dashboard',
            'owner.bar.*', 'owner.restaurant.pos.*',
            'bar.view', 'bar.sell', 'bar.excise', 'pos.view',
        ],

        'Restaurant POS / Waiter' => [
            'owner.dashboard',
            'owner.restaurant.pos.*', 'owner.restaurant.order.*',
            'pos.view', 'pos.sell',
        ],

        'Accounts' => [
            'owner.dashboard',
            'owner.report.*', 'owner.chart.*', 'reports.view', 'reports.gst',
            'owner.payment.*', 'owner.deposit.*', 'owner.withdraw.*', 'finance.view', 'finance.withdraw',
            'audit.view',
        ],

        'Auditor' => [
            'owner.dashboard',
            'owner.report.*', 'owner.chart.*', 'reports.view', 'reports.gst',
            'owner.booking.*', 'owner.manage.booking.*', 'owner.bookings.*', 'bookings.view',
            'owner.payment.*', 'finance.view',
            'owner.restaurant.*', 'pos.view',
            'owner.housekeeping.*', 'housekeeping.view',
            'owner.bar.*', 'bar.view',
            'owner.banquet.*',
            'audit.view',
            self::GUEST_REQUESTS_CODE, 'guest_requests.view',
        ],
    ];

    /** Make sure every code the templates reference exists in permissions table. */
    public static function ensureCodes(): void
    {
        // 1. Ensure Guest Requests code exists
        $code = Permission::where('code', self::GUEST_REQUESTS_CODE)->first();
        if (!$code) {
            $code = new Permission();
            $code->code = self::GUEST_REQUESTS_CODE;
            $code->name = 'Guest Requests';
            $code->group = 'Bookings';
            $code->save();
        }

        // 2. Ensure all standard dot-notation permissions exist
        foreach (self::$STANDARD_PERMISSIONS as $p) {
            $existing = Permission::where('code', $p['code'])->first();
            if (!$existing) {
                $perm = new Permission();
                $perm->code = $p['code'];
                $perm->name = $p['name'];
                $perm->group = $p['group'];
                $perm->save();
            }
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
