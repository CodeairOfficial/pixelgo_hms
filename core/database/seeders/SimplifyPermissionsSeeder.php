<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Permission;
use Illuminate\Support\Facades\Schema;

class SimplifyPermissionsSeeder extends Seeder
{
    public function run()
    {
        // 1. Clear old bloated permissions and dirty pivot records
        Schema::disableForeignKeyConstraints();
        DB::table('permission_role')->truncate();
        Permission::truncate();
        Schema::enableForeignKeyConstraints();

        // 2. Clear role caches for owners
        try {
            \Illuminate\Support\Facades\Cache::flush();
        } catch (\Exception $e) {}

        // 3. Define simplified Wildcard Permissions based on business modules
        $newPermissions = [
            // Core Access
            ['code' => 'owner.dashboard', 'name' => 'View Dashboard & Core Auth', 'group' => 'Core'],

            // Staff & Security
            ['code' => 'owner.staff.*',  'name' => 'Manage Staff Members', 'group' => 'Staff Management'],
            ['code' => 'owner.roles.*',  'name' => 'Manage Roles & Permissions', 'group' => 'Staff Management'],
            
            // Hotel Management
            ['code' => 'owner.hotels.*',       'name' => 'Manage Properties (Hotels/Resorts)', 'group' => 'Hotel Management'],
            ['code' => 'owner.hotel.setting.*','name' => 'Configure Hotel Settings', 'group' => 'Hotel Management'],
            
            // Rooms & Amenities
            ['code' => 'owner.hotel.room.*',      'name' => 'Manage Rooms', 'group' => 'Room Management'],
            ['code' => 'owner.hotel.room.type.*', 'name' => 'Manage Room Types', 'group' => 'Room Management'],
            ['code' => 'owner.hotel.extra_services.*', 'name' => 'Manage Extra Services', 'group' => 'Room Management'],
            ['code' => 'owner.rooms.*',           'name' => 'Manage Rooms V2', 'group' => 'Room Management'],
            ['code' => 'owner.room.types.*',      'name' => 'Manage Room Types V2', 'group' => 'Room Management'],

            // Bookings (Global)
            ['code' => 'owner.booking.*',         'name' => 'Manage Bookings Overview', 'group' => 'Bookings'],
            ['code' => 'owner.manage.booking.*',  'name' => 'Manage Booking Details', 'group' => 'Bookings'],
            ['code' => 'owner.book.room.*',       'name' => 'Create New Bookings', 'group' => 'Bookings'],
            ['code' => 'owner.cancel.booking.*',  'name' => 'Cancel Bookings', 'group' => 'Bookings'],
            ['code' => 'owner.bookings.*',        'name' => 'Bookings Operations V2', 'group' => 'Bookings'],
            ['code' => 'owner.request.booking.*', 'name' => 'Process Booking Requests', 'group' => 'Bookings'],

            // Resort Specifics
            ['code' => 'owner.resort.*', 'name' => 'Manage Resort Activities & Packages', 'group' => 'Resort Management'],

            // Finance & Pricing
            ['code' => 'owner.payment.*',   'name' => 'Manage Payments', 'group' => 'Finance & Accounting'],
            ['code' => 'owner.withdraw.*',  'name' => 'Manage Withdrawals', 'group' => 'Finance & Accounting'],
            ['code' => 'owner.deposit.*',   'name' => 'Manage Gateway Deposits', 'group' => 'Finance & Accounting'],
            ['code' => 'owner.pricing.*',   'name' => 'Manage Special/Corporate Pricing', 'group' => 'Pricing Management'],
            ['code' => 'owner.discount.*',  'name' => 'Manage Discounts', 'group' => 'Pricing Management'],

            // Restaurant & POS
            ['code' => 'owner.restaurant.pos.*',   'name' => 'Access POS Terminal', 'group' => 'Restaurant Management'],
            ['code' => 'owner.restaurant.order.*', 'name' => 'Manage Restaurant Orders', 'group' => 'Restaurant Management'],
            ['code' => 'owner.restaurant.kitchen.*','name' => 'Access Kitchen Control', 'group' => 'Restaurant Management'],
            ['code' => 'owner.restaurant.menu.*',  'name' => 'Manage Menus & Items', 'group' => 'Restaurant Management'],
            ['code' => 'owner.restaurant.inventory.*','name' => 'Manage Restaurant Inventory', 'group' => 'Restaurant Management'],
            ['code' => 'owner.restaurant.*',       'name' => 'Full Restaurant Administration', 'group' => 'Restaurant Management'],

            // Housekeeping
            ['code' => 'owner.housekeeping.*', 'name' => 'Manage Housekeeping Tasks', 'group' => 'Housekeeping & Maintenance'],
            ['code' => 'owner.cleaning.*',     'name' => 'Manage Cleaning Workflows', 'group' => 'Housekeeping & Maintenance'],
            ['code' => 'owner.maintenance.*',  'name' => 'Manage Maintenance Tickets', 'group' => 'Housekeeping & Maintenance'],

            // Bar System
            ['code' => 'owner.bar.*', 'name' => 'Access Bar Terminal & System', 'group' => 'Bar Management'],
            
            // Banquet & Lawns
            ['code' => 'owner.banquet.*', 'name' => 'Manage Banquet Halls & Lawns', 'group' => 'Banquet Management'],

            // Additional System Items
            ['code' => 'owner.domain.*', 'name' => 'Manage Subdomain & Domain Mapping', 'group' => 'System & Setup'],
            ['code' => 'owner.theme.*',  'name' => 'Manage Theme & UI Templates', 'group' => 'System & Setup'],
            ['code' => 'owner.profile*', 'name' => 'Manage Profile Settings', 'group' => 'System & Setup'],
            ['code' => 'owner.password*','name' => 'Change Passwords', 'group' => 'System & Setup'],

            // Reports & System
            ['code' => 'owner.report.*', 'name' => 'View Reports', 'group' => 'Reports & Analytics'],
            ['code' => 'owner.chart.*',  'name' => 'View Analytic Charts', 'group' => 'Reports & Analytics'],
            
            // Allow all others
            ['code' => 'owner.*', 'name' => 'Super Administrator (Full System Access)', 'group' => 'Core']
        ];

        foreach ($newPermissions as $perm) {
            Permission::firstOrCreate($perm);
        }
    }
}
