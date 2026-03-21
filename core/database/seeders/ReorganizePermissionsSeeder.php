<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Permission;
use Illuminate\Support\Str;

class ReorganizePermissionsSeeder extends Seeder
{
    public function run()
    {
        $groupMappings = [
            'owner.dashboard' => 'Dashboard',
            'owner.authorization' => 'Dashboard',
            'owner.notifications' => 'Dashboard',
            'owner.profile' => 'Dashboard',
            'owner.password' => 'Dashboard',
            
            // Hotel Management
            'owner.hotel.setting.*' => 'Hotel Management',
            'owner.hotels.*' => 'Hotel Management',
            'owner.domain.*' => 'Hotel Management',
            'owner.theme.*' => 'Hotel Management',
            
            // Room Management
            'owner.hotel.room.*' => 'Room Management',
            'owner.hotel.room.type.*' => 'Room Management',
            'owner.hotel.extra_services.*' => 'Room Management',
            
            // Bookings
            'owner.booking.*' => 'Bookings',
            'owner.manage.booking.*' => 'Bookings',
            'owner.book.room.*' => 'Bookings',
            'owner.request.booking.*' => 'Bookings',
            'owner.cancel.booking.*' => 'Bookings',
            
            // Restaurant Management
            'owner.restaurant.area.*' => 'Restaurant Management',
            'owner.restaurant.table.*' => 'Restaurant Management',
            'owner.restaurant.category.*' => 'Restaurant Management',
            'owner.restaurant.group.*' => 'Restaurant Management',
            'owner.restaurant.item.*' => 'Restaurant Management',
            'owner.restaurant.variant.*' => 'Restaurant Management',
            'owner.restaurant.inventory.*' => 'Restaurant Management', // inventory-item, inventory-movement
            'owner.restaurant.inventory.item.*' => 'Restaurant Management',
            'owner.restaurant.inventory.movement.*' => 'Restaurant Management',
            'owner.restaurant.waste.log.*' => 'Restaurant Management',
            'owner.restaurant.damage.*' => 'Restaurant Management',
            'owner.restaurant.return.*' => 'Restaurant Management',
            'owner.restaurant.purchase.*' => 'Restaurant Management',
            'owner.restaurant.supplier.*' => 'Restaurant Management',
            'owner.restaurant.order.*' => 'Restaurant Management',
            'owner.restaurant.kitchen.*' => 'Restaurant Management',
            'owner.restaurant.pos.*' => 'Restaurant Management',
            'owner.restaurant.report.*' => 'Restaurant Management',
            
            // Housekeeping & Maintenance
            'owner.housekeeping.*' => 'Housekeeping & Maintenance',
            'owner.cleaning.*' => 'Housekeeping & Maintenance',
            'owner.maintenance.*' => 'Housekeeping & Maintenance',
            
            // Finance
            'owner.payment.*' => 'Finance & Accounting',
            'owner.withdraw.*' => 'Finance & Accounting',
            'owner.chart.payment' => 'Finance & Accounting',
            
            // Reports
            'owner.report.*' => 'Reports & Analytics',
            'owner.chart.booking' => 'Reports & Analytics',
            
            // Staff & Roles
            'owner.staff.*' => 'Staff Management',
            'owner.roles.*' => 'Staff Management',
            
            // Pricing
            'owner.pricing.*' => 'Pricing Management',
            'owner.discount.*' => 'Pricing Management',
            'owner.corporate.*' => 'Pricing Management',
        ];

        $permissions = Permission::all();

        foreach ($permissions as $permission) {
            $newGroup = null;

            foreach ($groupMappings as $pattern => $group) {
                if (Str::is($pattern, $permission->code)) {
                    $newGroup = $group;
                    break;
                }
            }

            // Fallback for specific unmapped ones or general matches
            if (!$newGroup) {
                if (Str::contains($permission->code, 'restaurant')) {
                    $newGroup = 'Restaurant Management';
                } elseif (Str::contains($permission->code, 'hotel')) {
                    $newGroup = 'Hotel Management';
                } else {
                    $newGroup = 'Other'; 
                }
            }

            $permission->group = $newGroup;
            $permission->save();
        }
    }
}
