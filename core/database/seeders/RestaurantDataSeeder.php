<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Owner;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class RestaurantDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $owner = Owner::first();
        if (!$owner) {
            $this->command->error('No owner found! Please create an owner first.');
            return;
        }

        $hotel = $owner->hotels()->first();
        if (!$hotel) {
            $this->command->error('No hotel found for the owner! Please create a hotel first.');
            return;
        }

        $vendorId = $owner->id;
        $hotelId = $hotel->id;

        // Find the restaurant outlet for this owner
        $outlet = DB::table('business_outlets')
            ->where('owner_id', $vendorId)
            ->where('module', 'restaurant')
            ->first();
        $outletId = $outlet ? $outlet->id : $hotelId;

        $this->command->info("Seeding restaurant data for Owner ID: $vendorId, Hotel ID: $hotelId, Outlet ID: $outletId");

        // Helper to get next ID
        $getNextId = function ($table) {
            return DB::table($table)->max('id') + 1;
        };

        // 1. Areas
        $areas = ['Terrace', 'Hall'];
        $areaIds = [];

        foreach ($areas as $areaName) {
            // Check if exists
            $existing = DB::table('restaurant_areas')
                ->where('vendor_id', $vendorId)
                ->where('outlet_id', $outletId)
                ->where('name', $areaName)
                ->first();

            if ($existing) {
                $areaIds[$areaName] = $existing->id;
            } else {
                $newId = $getNextId('restaurant_areas');
                DB::table('restaurant_areas')->insert([
                    'id' => $newId,
                    'vendor_id' => $vendorId,
                    'hotel_id' => $hotelId,
                    'outlet_id' => $outletId,
                    'name' => $areaName,
                    'is_active' => 1,
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ]);
                $areaIds[$areaName] = $newId;
            }
        }
        $this->command->info('Areas seeded.');

        // 2. Tables (10 Tables)
        for ($i = 1; $i <= 10; $i++) {
            $tableName = 'Table ' . $i;
            $areaName = ($i <= 5) ? 'Hall' : 'Terrace';
            
            $existing = DB::table('restaurant_tables')
                ->where('vendor_id', $vendorId)
                ->where('outlet_id', $outletId)
                ->where('name', $tableName)
                ->first();

            if (!$existing) {
                DB::table('restaurant_tables')->insert([
                    'id' => $getNextId('restaurant_tables'),
                    'vendor_id' => $vendorId,
                    'hotel_id' => $hotelId,
                    'outlet_id' => $outletId,
                    'area_id' => $areaIds[$areaName],
                    'name' => $tableName,
                    'capacity' => rand(2, 6),
                    'is_active' => 1,
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ]);
            }
        }
        $this->command->info('Tables seeded.');

        // 3. Groups
        $groups = ['Veg', 'Non-Veg', 'Beverages', 'Desserts'];
        $groupIds = [];
        foreach ($groups as $groupName) {
            $existing = DB::table('restaurant_groups')
                ->where('vendor_id', $vendorId)
                ->where('outlet_id', $outletId)
                ->where('name', $groupName)
                ->first();

            if ($existing) {
                $groupIds[$groupName] = $existing->id;
            } else {
                $newId = $getNextId('restaurant_groups');
                DB::table('restaurant_groups')->insert([
                    'id' => $newId,
                    'vendor_id' => $vendorId,
                    'hotel_id' => $hotelId,
                    'outlet_id' => $outletId,
                    'name' => $groupName,
                    'is_active' => 1,
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ]);
                $groupIds[$groupName] = $newId;
            }
        }
        $this->command->info('Groups seeded.');

        // 4. Categories & Items
        $menu = [
            'Starters' => [
                'Paneer Tikka' => ['group' => 'Veg', 'price' => 250],
                'Chicken Tikka' => ['group' => 'Non-Veg', 'price' => 320],
                'Hara Bhara Kebab' => ['group' => 'Veg', 'price' => 220],
                'Fish Fry' => ['group' => 'Non-Veg', 'price' => 350],
                'Gobi Manchurian' => ['group' => 'Veg', 'price' => 200],
            ],
            'Main Course (Indian)' => [
                'Butter Chicken' => ['group' => 'Non-Veg', 'price' => 380],
                'Paneer Butter Masala' => ['group' => 'Veg', 'price' => 280],
                'Dal Makhani' => ['group' => 'Veg', 'price' => 240],
                'Rogan Josh' => ['group' => 'Non-Veg', 'price' => 420],
                'Palak Paneer' => ['group' => 'Veg', 'price' => 260],
                'Chicken Biryani' => ['group' => 'Non-Veg', 'price' => 350],
                'Veg Biryani' => ['group' => 'Veg', 'price' => 250],
            ],
            'Breads' => [
                'Tandoori Roti' => ['group' => 'Veg', 'price' => 40],
                'Butter Naan' => ['group' => 'Veg', 'price' => 60],
                'Garlic Naan' => ['group' => 'Veg', 'price' => 75],
                'Lachha Paratha' => ['group' => 'Veg', 'price' => 70],
            ],
            'South Indian' => [
                'Masala Dosa' => ['group' => 'Veg', 'price' => 120],
                'Idli Sambar' => ['group' => 'Veg', 'price' => 80],
                'Chicken Chettinad' => ['group' => 'Non-Veg', 'price' => 360],
            ],
            'Chinese' => [
                'Veg Hakka Noodles' => ['group' => 'Veg', 'price' => 220],
                'Chicken Fried Rice' => ['group' => 'Non-Veg', 'price' => 260],
                'Chilli Chicken' => ['group' => 'Non-Veg', 'price' => 320],
            ],
            'Desserts' => [
                'Gulab Jamun' => ['group' => 'Desserts', 'price' => 100],
                'Rasmalai' => ['group' => 'Desserts', 'price' => 120],
                'Vanilla Ice Cream' => ['group' => 'Desserts', 'price' => 150],
            ],
            'Beverages' => [
                'Masala Chai' => ['group' => 'Beverages', 'price' => 50],
                'Fresh Lime Soda' => ['group' => 'Beverages', 'price' => 80],
                'Lassi (Sweet/Salt)' => ['group' => 'Beverages', 'price' => 100],
            ]
        ];

        foreach ($menu as $categoryName => $items) {
            $existingCat = DB::table('restaurant_categories')
                ->where('vendor_id', $vendorId)
                ->where('outlet_id', $outletId)
                ->where('name', $categoryName)
                ->first();

            if ($existingCat) {
                $categoryId = $existingCat->id;
            } else {
                $categoryId = $getNextId('restaurant_categories');
                DB::table('restaurant_categories')->insert([
                    'id' => $categoryId,
                    'vendor_id' => $vendorId,
                    'owner_id' => $vendorId,
                    'hotel_id' => $hotelId,
                    'outlet_id' => $outletId,
                    'name' => $categoryName,
                    'is_active' => 1,
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ]);
            }

            foreach ($items as $itemName => $details) {
                $groupId = $groupIds[$details['group']] ?? $groupIds['Veg'];

                $existingItem = DB::table('restaurant_items')
                    ->where('vendor_id', $vendorId)
                    ->where('outlet_id', $outletId)
                    ->where('name', $itemName)
                    ->first();

                if ($existingItem) {
                    $itemId = $existingItem->id;
                } else {
                    $itemId = $getNextId('restaurant_items');
                    DB::table('restaurant_items')->insert([
                        'id' => $itemId,
                        'vendor_id' => $vendorId,
                        'owner_id' => $vendorId,
                        'hotel_id' => $hotelId,
                        'outlet_id' => $outletId,
                        'group_id' => $groupId,
                        'category_id' => $categoryId,
                        'name' => $itemName,
                        'description' => 'Delicious ' . $itemName,
                        'price' => $details['price'],
                        'is_active' => 1,
                        'created_at' => Carbon::now(),
                        'updated_at' => Carbon::now(),
                    ]);
                }

                // 5. Variants
                if (strpos($itemName, 'Chicken') !== false || strpos($itemName, 'Paneer') !== false || strpos($itemName, 'Dal') !== false) {
                    $variants = [
                        ['name' => 'Half', 'price' => round($details['price'] * 0.6)],
                        ['name' => 'Full', 'price' => $details['price']]
                    ];

                    foreach ($variants as $variant) {
                        $existingVariant = DB::table('restaurant_item_variants')
                            ->where('vendor_id', $vendorId)
                            ->where('outlet_id', $outletId)
                            ->where('item_id', $itemId)
                            ->where('name', $variant['name'])
                            ->first();

                        if (!$existingVariant) {
                            DB::table('restaurant_item_variants')->insert([
                                'id' => $getNextId('restaurant_item_variants'),
                                'vendor_id' => $vendorId,
                                'owner_id' => $vendorId,
                                'hotel_id' => $hotelId,
                                'outlet_id' => $outletId,
                                'item_id' => $itemId,
                                'name' => $variant['name'],
                                'price' => $variant['price'],
                                'is_active' => 1,
                                'created_at' => Carbon::now(),
                                'updated_at' => Carbon::now(),
                            ]);
                        }
                    }
                }
            }
        }
        $this->command->info('Menu items and variants seeded.');
        
        $this->command->info('Restaurant data seeding completed successfully!');
    }
}
