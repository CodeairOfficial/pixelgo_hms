<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Restaurant\RestaurantCategory as Category;
use App\Models\Restaurant\RestaurantGroup as Group;
use App\Models\Restaurant\RestaurantItem as Item;
use App\Models\Restaurant\RestaurantItemVariant as Variant;
use App\Models\Owner;

class RestaurantMenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $owners = Owner::all();
        foreach ($owners as $owner) {
            $ownerId = $owner->id;

            // Find all restaurant outlets for this owner
            $outlets = DB::table('business_outlets')
                ->where('owner_id', $ownerId)
                ->where('module', 'restaurant')
                ->pluck('id')
                ->toArray();

            if (empty($outlets)) {
                $hotel = $owner->hotels()->first();
                $outlets = [$hotel ? $hotel->id : 0];
            }

            foreach ($outlets as $outletId) {
                // Delete existing data for the owner and outlet
                Variant::where('owner_id', $ownerId)->where('outlet_id', $outletId)->delete();
                Item::where('owner_id', $ownerId)->where('outlet_id', $outletId)->delete();
                Group::where('owner_id', $ownerId)->where('outlet_id', $outletId)->delete();
                Category::where('owner_id', $ownerId)->where('outlet_id', $outletId)->delete();

                $categories = [
                    ['name' => 'Appetizers', 'is_active' => 1, 'owner_id' => $ownerId, 'outlet_id' => $outletId],
                    ['name' => 'Soups', 'is_active' => 1, 'owner_id' => $ownerId, 'outlet_id' => $outletId],
                    ['name' => 'Main Course', 'is_active' => 1, 'owner_id' => $ownerId, 'outlet_id' => $outletId],
                    ['name' => 'Breads', 'is_active' => 1, 'owner_id' => $ownerId, 'outlet_id' => $outletId],
                    ['name' => 'Rice', 'is_active' => 1, 'owner_id' => $ownerId, 'outlet_id' => $outletId],
                    ['name' => 'Desserts', 'is_active' => 1, 'owner_id' => $ownerId, 'outlet_id' => $outletId],
                    ['name' => 'Beverages', 'is_active' => 1, 'owner_id' => $ownerId, 'outlet_id' => $outletId],
                    ['name' => 'Salads', 'is_active' => 1, 'owner_id' => $ownerId, 'outlet_id' => $outletId],
                    ['name' => 'Tandoori', 'is_active' => 1, 'owner_id' => $ownerId, 'outlet_id' => $outletId],
                    ['name' => 'Seafood', 'is_active' => 1, 'owner_id' => $ownerId, 'outlet_id' => $outletId],
                ];

                $categoryIds = [];
                foreach ($categories as $category) {
                    $cat = Category::create($category);
                    $categoryIds[$cat->name] = $cat->id;
                }

                $groups = [
                    ['name' => 'Vegetarian', 'is_active' => 1, 'owner_id' => $ownerId, 'outlet_id' => $outletId],
                    ['name' => 'Non-Vegetarian', 'is_active' => 1, 'owner_id' => $ownerId, 'outlet_id' => $outletId],
                    ['name' => 'Vegan', 'is_active' => 1, 'owner_id' => $ownerId, 'outlet_id' => $outletId],
                    ['name' => 'Gluten-Free', 'is_active' => 1, 'owner_id' => $ownerId, 'outlet_id' => $outletId],
                ];

                $groupIds = [];
                foreach ($groups as $group) {
                    $grp = Group::create($group);
                    $groupIds[$grp->name] = $grp->id;
                }

                $items = [
                    // Appetizers
                    ['name' => 'Samosa', 'cat' => 'Appetizers', 'grp' => 'Vegetarian', 'price' => 150],
                    ['name' => 'Paneer Tikka', 'cat' => 'Appetizers', 'grp' => 'Vegetarian', 'price' => 250],
                    ['name' => 'Chicken Tikka', 'cat' => 'Appetizers', 'grp' => 'Non-Vegetarian', 'price' => 300],
                    ['name' => 'Fish Amritsari', 'cat' => 'Appetizers', 'grp' => 'Non-Vegetarian', 'price' => 350],
                    ['name' => 'Aloo Tikki', 'cat' => 'Appetizers', 'grp' => 'Vegetarian', 'price' => 120],
                    ['name' => 'Hara Bhara Kabab', 'cat' => 'Appetizers', 'grp' => 'Vegetarian', 'price' => 200],
                    ['name' => 'Chilli Paneer', 'cat' => 'Appetizers', 'grp' => 'Vegetarian', 'price' => 280],
                    ['name' => 'Chicken 65', 'cat' => 'Appetizers', 'grp' => 'Non-Vegetarian', 'price' => 320],
                    ['name' => 'Mutton Seekh Kabab', 'cat' => 'Appetizers', 'grp' => 'Non-Vegetarian', 'price' => 380],
                    ['name' => 'Prawns Koliwada', 'cat' => 'Appetizers', 'grp' => 'Non-Vegetarian', 'price' => 400],

                    // Soups
                    ['name' => 'Tomato Soup', 'cat' => 'Soups', 'grp' => 'Vegetarian', 'price' => 150],
                    ['name' => 'Mulligatawny Soup', 'cat' => 'Soups', 'grp' => 'Non-Vegetarian', 'price' => 180],
                    ['name' => 'Hot and Sour Soup', 'cat' => 'Soups', 'grp' => 'Vegetarian', 'price' => 160],
                    ['name' => 'Sweet Corn Soup', 'cat' => 'Soups', 'grp' => 'Vegetarian', 'price' => 160],
                    ['name' => 'Chicken Manchow Soup', 'cat' => 'Soups', 'grp' => 'Non-Vegetarian', 'price' => 200],

                    // Main Course - Vegetarian
                    ['name' => 'Palak Paneer', 'cat' => 'Main Course', 'grp' => 'Vegetarian', 'price' => 300],
                    ['name' => 'Kadai Paneer', 'cat' => 'Main Course', 'grp' => 'Vegetarian', 'price' => 320],
                    ['name' => 'Paneer Butter Masala', 'cat' => 'Main Course', 'grp' => 'Vegetarian', 'price' => 350],
                    ['name' => 'Malai Kofta', 'cat' => 'Main Course', 'grp' => 'Vegetarian', 'price' => 330],
                    ['name' => 'Navratan Korma', 'cat' => 'Main Course', 'grp' => 'Vegetarian', 'price' => 340],
                    ['name' => 'Dal Makhani', 'cat' => 'Main Course', 'grp' => 'Vegetarian', 'price' => 280],
                    ['name' => 'Dal Tadka', 'cat' => 'Main Course', 'grp' => 'Vegetarian', 'price' => 250],
                    ['name' => 'Chole Bhature', 'cat' => 'Main Course', 'grp' => 'Vegetarian', 'price' => 280],
                    ['name' => 'Aloo Gobi', 'cat' => 'Main Course', 'grp' => 'Vegetarian', 'price' => 260],
                    ['name' => 'Baingan Bharta', 'cat' => 'Main Course', 'grp' => 'Vegetarian', 'price' => 270],
                    ['name' => 'Bhindi Masala', 'cat' => 'Main Course', 'grp' => 'Vegetarian', 'price' => 260],
                    ['name' => 'Mushroom Masala', 'cat' => 'Main Course', 'grp' => 'Vegetarian', 'price' => 300],
                    ['name' => 'Veg Kolhapuri', 'cat' => 'Main Course', 'grp' => 'Vegetarian', 'price' => 310],
                    ['name' => 'Sarson ka Saag', 'cat' => 'Main Course', 'grp' => 'Vegetarian', 'price' => 320],

                    // Main Course - Non-Vegetarian
                    ['name' => 'Butter Chicken', 'cat' => 'Main Course', 'grp' => 'Non-Vegetarian', 'price' => 400],
                    ['name' => 'Chicken Tikka Masala', 'cat' => 'Main Course', 'grp' => 'Non-Vegetarian', 'price' => 420],
                    ['name' => 'Kadai Chicken', 'cat' => 'Main Course', 'grp' => 'Non-Vegetarian', 'price' => 410],
                    ['name' => 'Rogan Josh', 'cat' => 'Main Course', 'grp' => 'Non-Vegetarian', 'price' => 450],
                    ['name' => 'Laal Maas', 'cat' => 'Main Course', 'grp' => 'Non-Vegetarian', 'price' => 480],
                    ['name' => 'Goan Fish Curry', 'cat' => 'Main Course', 'grp' => 'Non-Vegetarian', 'price' => 450],
                    ['name' => 'Prawn Malai Curry', 'cat' => 'Main Course', 'grp' => 'Non-Vegetarian', 'price' => 480],
                    ['name' => 'Mutton Korma', 'cat' => 'Main Course', 'grp' => 'Non-Vegetarian', 'price' => 460],
                    ['name' => 'Chicken Chettinad', 'cat' => 'Main Course', 'grp' => 'Non-Vegetarian', 'price' => 430],
                    ['name' => 'Egg Curry', 'cat' => 'Main Course', 'grp' => 'Non-Vegetarian', 'price' => 300],

                    // Breads
                    ['name' => 'Naan', 'cat' => 'Breads', 'grp' => 'Vegetarian', 'price' => 50],
                    ['name' => 'Garlic Naan', 'cat' => 'Breads', 'grp' => 'Vegetarian', 'price' => 60],
                    ['name' => 'Butter Naan', 'cat' => 'Breads', 'grp' => 'Vegetarian', 'price' => 60],
                    ['name' => 'Tandoori Roti', 'cat' => 'Breads', 'grp' => 'Vegetarian', 'price' => 40],
                    ['name' => 'Missi Roti', 'cat' => 'Breads', 'grp' => 'Vegetarian', 'price' => 50],
                    ['name' => 'Lachha Paratha', 'cat' => 'Breads', 'grp' => 'Vegetarian', 'price' => 70],
                    ['name' => 'Aloo Paratha', 'cat' => 'Breads', 'grp' => 'Vegetarian', 'price' => 80],
                    ['name' => 'Paneer Paratha', 'cat' => 'Breads', 'grp' => 'Vegetarian', 'price' => 90],
                    ['name' => 'Keema Naan', 'cat' => 'Breads', 'grp' => 'Non-Vegetarian', 'price' => 120],
                    ['name' => 'Peshawari Naan', 'cat' => 'Breads', 'grp' => 'Vegetarian', 'price' => 100],

                    // Rice
                    ['name' => 'Steamed Rice', 'cat' => 'Rice', 'grp' => 'Vegetarian', 'price' => 100],
                    ['name' => 'Jeera Rice', 'cat' => 'Rice', 'grp' => 'Vegetarian', 'price' => 120],
                    ['name' => 'Veg Pulao', 'cat' => 'Rice', 'grp' => 'Vegetarian', 'price' => 180],
                    ['name' => 'Peas Pulao', 'cat' => 'Rice', 'grp' => 'Vegetarian', 'price' => 160],
                    ['name' => 'Veg Biryani', 'cat' => 'Rice', 'grp' => 'Vegetarian', 'price' => 250],
                    ['name' => 'Chicken Biryani', 'cat' => 'Rice', 'grp' => 'Non-Vegetarian', 'price' => 350],
                    ['name' => 'Mutton Biryani', 'cat' => 'Rice', 'grp' => 'Non-Vegetarian', 'price' => 400],
                    ['name' => 'Egg Biryani', 'cat' => 'Rice', 'grp' => 'Non-Vegetarian', 'price' => 280],

                    // Desserts
                    ['name' => 'Gulab Jamun', 'cat' => 'Desserts', 'grp' => 'Vegetarian', 'price' => 80],
                    ['name' => 'Rasmalai', 'cat' => 'Desserts', 'grp' => 'Vegetarian', 'price' => 100],
                    ['name' => 'Kheer', 'cat' => 'Desserts', 'grp' => 'Vegetarian', 'price' => 90],
                    ['name' => 'Gajar ka Halwa', 'cat' => 'Desserts', 'grp' => 'Vegetarian', 'price' => 120],
                    ['name' => 'Kulfi', 'cat' => 'Desserts', 'grp' => 'Vegetarian', 'price' => 90],
                    ['name' => 'Ice Cream', 'cat' => 'Desserts', 'grp' => 'Vegetarian', 'price' => 100],
                ];

                foreach ($items as $itemData) {
                    $catId = $categoryIds[$itemData['cat']] ?? null;
                    $grpId = $groupIds[$itemData['grp']] ?? null;

                    if (!$catId || !$grpId) {
                        continue;
                    }

                    $item = Item::create([
                        'name' => $itemData['name'],
                        'price' => $itemData['price'],
                        'category_id' => $catId,
                        'group_id' => $grpId,
                        'owner_id' => $ownerId,
                        'outlet_id' => $outletId,
                        'vendor_id' => $ownerId,
                        'is_active' => 1
                    ]);

                    if ($itemData['cat'] === 'Main Course') {
                        Variant::create([
                            'item_id' => $item->id,
                            'name' => 'Half',
                            'price' => (int) round($item->price * 0.6),
                            'is_active' => 1,
                            'owner_id' => $ownerId,
                            'outlet_id' => $outletId,
                            'vendor_id' => $ownerId
                        ]);
                        Variant::create([
                            'item_id' => $item->id,
                            'name' => 'Full',
                            'price' => (int) $item->price,
                            'is_active' => 1,
                            'owner_id' => $ownerId,
                            'outlet_id' => $outletId,
                            'vendor_id' => $ownerId
                        ]);
                    } elseif ($itemData['cat'] === 'Breads') {
                        Variant::create([
                            'item_id' => $item->id,
                            'name' => 'Plain',
                            'price' => (int) $item->price,
                            'is_active' => 1,
                            'owner_id' => $ownerId,
                            'outlet_id' => $outletId,
                            'vendor_id' => $ownerId
                        ]);
                        Variant::create([
                            'item_id' => $item->id,
                            'name' => 'Butter',
                            'price' => (int) ($item->price + 10),
                            'is_active' => 1,
                            'owner_id' => $ownerId,
                            'outlet_id' => $outletId,
                            'vendor_id' => $ownerId
                        ]);
                    } else {
                        Variant::create([
                            'item_id' => $item->id,
                            'name' => 'Regular',
                            'price' => (int) $item->price,
                            'is_active' => 1,
                            'owner_id' => $ownerId,
                            'outlet_id' => $outletId,
                            'vendor_id' => $ownerId
                        ]);
                    }
                }
            }
        }
    }
}