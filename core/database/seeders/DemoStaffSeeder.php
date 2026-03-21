<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\Permission;
use App\Models\Staff;
use App\Models\Owner;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DemoStaffSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $owner = Owner::find(1);
        if (!$owner) {
            $this->command->error('Owner with ID 1 not found. Please ensure an owner exists.');
            return;
        }

        $templates = [
            'Additional Hotel Owner' => ['*'], // All
            'Hotel Manager' => [
                'groups' => ['Hotel Management', 'Room Management', 'Bookings', 'Housekeeping & Maintenance', 'Staff Management', 'Reports & Analytics', 'Pricing Management', 'Dashboard']
            ],
            'Financial Manager' => [
                'groups' => ['Finance & Accounting', 'Reports & Analytics', 'Dashboard']
            ],
            'Receptionist' => [
                'groups' => ['Bookings', 'Room Management', 'Dashboard'],
                'codes' => ['owner.upcoming.booking.checkin', 'owner.pending.booking.checkin', 'owner.booking.todays.checkin']
            ],
            'Housekeeping' => [
                'groups' => ['Housekeeping & Maintenance', 'Room Management']
            ],
            'Restaurant Manager' => [
                'groups' => ['Restaurant Management', 'Reports & Analytics', 'Dashboard']
            ],
            'Kitchen Chef' => [
                'prefixes' => ['owner.restaurant.inventory', 'owner.restaurant.waste', 'owner.restaurant.order']
            ],
            'POS Operator' => [
                'prefixes' => ['owner.restaurant.pos', 'owner.restaurant.order', 'owner.restaurant.table']
            ]
        ];

        foreach ($templates as $roleName => $rules) {
            $this->command->info("Processing Role: $roleName");

            // 1. Create or Update Role
            $role = Role::firstOrCreate(
                ['name' => $roleName, 'owner_id' => $owner->id],
                ['name' => $roleName, 'owner_id' => $owner->id]
            );

            // 2. Resolve Permissions
            $permissionIds = collect();

            if (isset($rules[0]) && $rules[0] === '*') {
                // All Permissions
                $permissionIds = Permission::pluck('id');
            } else {
                if (isset($rules['groups'])) {
                    $p = Permission::whereIn('group', $rules['groups'])->pluck('id');
                    $permissionIds = $permissionIds->merge($p);
                }
                if (isset($rules['codes'])) {
                    $p = Permission::whereIn('code', $rules['codes'])->pluck('id');
                    $permissionIds = $permissionIds->merge($p);
                }
                if (isset($rules['prefixes'])) {
                    foreach ($rules['prefixes'] as $prefix) {
                        $p = Permission::where('code', 'LIKE', $prefix . '%')->pluck('id');
                        $permissionIds = $permissionIds->merge($p);
                    }
                }
            }

            // Sync Permissions
            $role->permissions()->sync($permissionIds->unique());
            $this->command->info("  - Assigned " . $permissionIds->unique()->count() . " permissions.");

            // 3. Create Demo Staff (in owners table)
            $email = Str::slug($roleName) . '@demo.com';
            
            $staff = Owner::where('email', $email)->first();
            
            if (!$staff) {
                $staff = new Owner();
                $staff->email = $email;
                $staff->password = Hash::make('password'); // Default password
                $staff->parent_id = $owner->id;
                $staff->firstname = $roleName;
                $staff->lastname = '(Demo)';
                $staff->mobile = '123456789' . rand(0, 9);
                $staff->dial_code = '1';
                $staff->country_code = 'US';
                $staff->status = 1; // Active
                $staff->role_id = $role->id;
                $staff->save();
            } else {
                // Update role if exists
                if ($staff->role_id != $role->id) {
                    $staff->role_id = $role->id;
                    $staff->save();
                }
            }

            $this->command->info("  - Staff User: $email (Password: password)");
        }
    }
}
