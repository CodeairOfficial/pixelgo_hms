<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Permission;

class PermissionUpdateSeeder extends Seeder
{
    public function run()
    {
        $permissions = [
            // Hotel Management
            ['code' => 'owner.hotels.index', 'name' => 'View Hotels', 'group' => 'Hotel Management'],
            ['code' => 'owner.hotels.create', 'name' => 'Create Hotel', 'group' => 'Hotel Management'],
            ['code' => 'owner.hotels.store', 'name' => 'Save Hotel', 'group' => 'Hotel Management'],
            ['code' => 'owner.hotels.update', 'name' => 'Update Hotel', 'group' => 'Hotel Management'],
            ['code' => 'owner.hotels.status', 'name' => 'Toggle Status', 'group' => 'Hotel Management'],
            ['code' => 'owner.hotels.default', 'name' => 'Set Default', 'group' => 'Hotel Management'],
            ['code' => 'owner.hotels.delete', 'name' => 'Delete Hotel', 'group' => 'Hotel Management'],
            
            // Housekeeping
            ['code' => 'owner.housekeeping.index', 'name' => 'View Tasks', 'group' => 'Housekeeping & Maintenance'],
            ['code' => 'owner.housekeeping.create', 'name' => 'Create Task', 'group' => 'Housekeeping & Maintenance'],
            ['code' => 'owner.housekeeping.store', 'name' => 'Save Task', 'group' => 'Housekeeping & Maintenance'],
            ['code' => 'owner.housekeeping.status', 'name' => 'Update Status', 'group' => 'Housekeeping & Maintenance'],

            // Cleaning Workflow
            ['code' => 'owner.cleaning.index', 'name' => 'View Workflows', 'group' => 'Housekeeping & Maintenance'],
            ['code' => 'owner.cleaning.create', 'name' => 'Create Workflow', 'group' => 'Housekeeping & Maintenance'],
            ['code' => 'owner.cleaning.store', 'name' => 'Save Workflow', 'group' => 'Housekeeping & Maintenance'],

            // Maintenance
            ['code' => 'owner.maintenance.index', 'name' => 'View Tickets', 'group' => 'Housekeeping & Maintenance'],
            ['code' => 'owner.maintenance.create', 'name' => 'Create Ticket', 'group' => 'Housekeeping & Maintenance'],
            ['code' => 'owner.maintenance.store', 'name' => 'Save Ticket', 'group' => 'Housekeeping & Maintenance'],
            ['code' => 'owner.maintenance.status', 'name' => 'Update Status', 'group' => 'Housekeeping & Maintenance'],

            // Ensure other existing permissions are grouped smartly (Updates existing)
            ['code' => 'owner.dashboard', 'name' => 'Dashboard', 'group' => 'Dashboard'],
            
            ['code' => 'owner.bookings.all', 'name' => 'All Bookings', 'group' => 'Bookings'],
            ['code' => 'owner.bookings.active', 'name' => 'Active Bookings', 'group' => 'Bookings'],
            ['code' => 'owner.bookings.pending', 'name' => 'Pending Bookings', 'group' => 'Bookings'],
            ['code' => 'owner.bookings.details', 'name' => 'Booking Details', 'group' => 'Bookings'],
            ['code' => 'owner.book.room', 'name' => 'Book Room', 'group' => 'Bookings'],
            
            ['code' => 'owner.room.types.index', 'name' => 'View Room Types', 'group' => 'Hotel Management'],
            ['code' => 'owner.room.types.manage', 'name' => 'Manage Room Types', 'group' => 'Hotel Management'],
            
            ['code' => 'owner.rooms.index', 'name' => 'View Rooms', 'group' => 'Hotel Management'],
            ['code' => 'owner.rooms.add', 'name' => 'Add Room', 'group' => 'Hotel Management'],
            ['code' => 'owner.rooms.update', 'name' => 'Update Room', 'group' => 'Hotel Management'],
        ];

        foreach ($permissions as $perm) {
            Permission::updateOrCreate(
                ['code' => $perm['code']],
                ['name' => $perm['name'], 'group' => $perm['group']]
            );
        }
    }
}
