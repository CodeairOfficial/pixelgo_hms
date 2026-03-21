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

            // Delete existing data for the owner
            Variant::where('owner_id', $ownerId)->delete();
            Item::where('owner_id', $ownerId)->delete();
            Group::where('owner_id', $ownerId)->delete();
            Category::where('owner_id', $ownerId)->delete();
        $categories = [
            ['name' => 'Appetizers', 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Soups', 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Main Course', 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Breads', 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Rice', 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Desserts', 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Beverages', 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Salads', 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Tandoori', 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Seafood', 'is_active' => 1, 'owner_id' => $ownerId],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }

        $groups = [
            ['name' => 'Vegetarian', 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Non-Vegetarian', 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Vegan', 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Gluten-Free', 'is_active' => 1, 'owner_id' => $ownerId],
        ];

        foreach ($groups as $group) {
            Group::create($group);
        }

        $items = [
            // Appetizers
            ['name' => 'Samosa', 'category_id' => 1, 'group_id' => 1, 'price' => 150, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Paneer Tikka', 'category_id' => 1, 'group_id' => 1, 'price' => 250, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Chicken Tikka', 'category_id' => 1, 'group_id' => 2, 'price' => 300, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Fish Amritsari', 'category_id' => 1, 'group_id' => 2, 'price' => 350, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Aloo Tikki', 'category_id' => 1, 'group_id' => 1, 'price' => 120, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Hara Bhara Kabab', 'category_id' => 1, 'group_id' => 1, 'price' => 200, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Chilli Paneer', 'category_id' => 1, 'group_id' => 1, 'price' => 280, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Chicken 65', 'category_id' => 1, 'group_id' => 2, 'price' => 320, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Mutton Seekh Kabab', 'category_id' => 1, 'group_id' => 2, 'price' => 380, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Prawns Koliwada', 'category_id' => 1, 'group_id' => 2, 'price' => 400, 'is_active' => 1, 'owner_id' => $ownerId],

            // Soups
            ['name' => 'Tomato Soup', 'category_id' => 2, 'group_id' => 1, 'price' => 150, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Mulligatawny Soup', 'category_id' => 2, 'group_id' => 2, 'price' => 180, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Hot and Sour Soup', 'category_id' => 2, 'group_id' => 1, 'price' => 160, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Sweet Corn Soup', 'category_id' => 2, 'group_id' => 1, 'price' => 160, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Chicken Manchow Soup', 'category_id' => 2, 'group_id' => 2, 'price' => 200, 'is_active' => 1, 'owner_id' => $ownerId],

            // Main Course - Vegetarian
            ['name' => 'Palak Paneer', 'category_id' => 3, 'group_id' => 1, 'price' => 300, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Kadai Paneer', 'category_id' => 3, 'group_id' => 1, 'price' => 320, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Paneer Butter Masala', 'category_id' => 3, 'group_id' => 1, 'price' => 350, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Malai Kofta', 'category_id' => 3, 'group_id' => 1, 'price' => 330, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Navratan Korma', 'category_id' => 3, 'group_id' => 1, 'price' => 340, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Dal Makhani', 'category_id' => 3, 'group_id' => 1, 'price' => 280, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Dal Tadka', 'category_id' => 3, 'group_id' => 1, 'price' => 250, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Chole Bhature', 'category_id' => 3, 'group_id' => 1, 'price' => 280, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Aloo Gobi', 'category_id' => 3, 'group_id' => 1, 'price' => 260, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Baingan Bharta', 'category_id' => 3, 'group_id' => 1, 'price' => 270, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Bhindi Masala', 'category_id' => 3, 'group_id' => 1, 'price' => 260, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Mushroom Masala', 'category_id' => 3, 'group_id' => 1, 'price' => 300, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Veg Kolhapuri', 'category_id' => 3, 'group_id' => 1, 'price' => 310, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Sarson ka Saag', 'category_id' => 3, 'group_id' => 1, 'price' => 320, 'is_active' => 1, 'owner_id' => $ownerId],

            // Main Course - Non-Vegetarian
            ['name' => 'Butter Chicken', 'category_id' => 3, 'group_id' => 2, 'price' => 400, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Chicken Tikka Masala', 'category_id' => 3, 'group_id' => 2, 'price' => 420, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Kadai Chicken', 'category_id' => 3, 'group_id' => 2, 'price' => 410, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Rogan Josh', 'category_id' => 3, 'group_id' => 2, 'price' => 450, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Laal Maas', 'category_id' => 3, 'group_id' => 2, 'price' => 480, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Goan Fish Curry', 'category_id' => 3, 'group_id' => 2, 'price' => 450, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Prawn Malai Curry', 'category_id' => 3, 'group_id' => 2, 'price' => 480, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Mutton Korma', 'category_id' => 3, 'group_id' => 2, 'price' => 460, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Chicken Chettinad', 'category_id' => 3, 'group_id' => 2, 'price' => 430, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Egg Curry', 'category_id' => 3, 'group_id' => 2, 'price' => 300, 'is_active' => 1, 'owner_id' => $ownerId],

            // Breads
            ['name' => 'Naan', 'category_id' => 4, 'group_id' => 1, 'price' => 50, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Garlic Naan', 'category_id' => 4, 'group_id' => 1, 'price' => 60, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Butter Naan', 'category_id' => 4, 'group_id' => 1, 'price' => 60, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Tandoori Roti', 'category_id' => 4, 'group_id' => 1, 'price' => 40, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Missi Roti', 'category_id' => 4, 'group_id' => 1, 'price' => 50, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Lachha Paratha', 'category_id' => 4, 'group_id' => 1, 'price' => 70, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Aloo Paratha', 'category_id' => 4, 'group_id' => 1, 'price' => 80, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Paneer Paratha', 'category_id' => 4, 'group_id' => 1, 'price' => 90, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Keema Naan', 'category_id' => 4, 'group_id' => 2, 'price' => 120, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Peshawari Naan', 'category_id' => 4, 'group_id' => 1, 'price' => 100, 'is_active' => 1, 'owner_id' => $ownerId],

            // Rice
            ['name' => 'Steamed Rice', 'category_id' => 5, 'group_id' => 1, 'price' => 100, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Jeera Rice', 'category_id' => 5, 'group_id' => 1, 'price' => 120, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Veg Pulao', 'category_id' => 5, 'group_id' => 1, 'price' => 200, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Chicken Biryani', 'category_id' => 5, 'group_id' => 2, 'price' => 350, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Mutton Biryani', 'category_id' => 5, 'group_id' => 2, 'price' => 450, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Hyderabadi Biryani', 'category_id' => 5, 'group_id' => 2, 'price' => 480, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Veg Biryani', 'category_id' => 5, 'group_id' => 1, 'price' => 300, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Lemon Rice', 'category_id' => 5, 'group_id' => 1, 'price' => 150, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Curd Rice', 'category_id' => 5, 'group_id' => 1, 'price' => 160, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Prawn Biryani', 'category_id' => 5, 'group_id' => 2, 'price' => 500, 'is_active' => 1, 'owner_id' => $ownerId],

            // Desserts
            ['name' => 'Gulab Jamun', 'category_id' => 6, 'group_id' => 1, 'price' => 100, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Rasmalai', 'category_id' => 6, 'group_id' => 1, 'price' => 120, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Gajar Ka Halwa', 'category_id' => 6, 'group_id' => 1, 'price' => 150, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Jalebi with Rabri', 'category_id' => 6, 'group_id' => 1, 'price' => 180, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Kulfi', 'category_id' => 6, 'group_id' => 1, 'price' => 100, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Moong Dal Halwa', 'category_id' => 6, 'group_id' => 1, 'price' => 160, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Shahi Tukda', 'category_id' => 6, 'group_id' => 1, 'price' => 200, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Phirni', 'category_id' => 6, 'group_id' => 1, 'price' => 130, 'is_active' => 1, 'owner_id' => $ownerId],

            // Beverages
            ['name' => 'Lassi', 'category_id' => 7, 'group_id' => 1, 'price' => 80, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Masala Chai', 'category_id' => 7, 'group_id' => 1, 'price' => 50, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Jaljeera', 'category_id' => 7, 'group_id' => 1, 'price' => 70, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Aam Panna', 'category_id' => 7, 'group_id' => 1, 'price' => 90, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Buttermilk', 'category_id' => 7, 'group_id' => 1, 'price' => 60, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Filter Coffee', 'category_id' => 7, 'group_id' => 1, 'price' => 80, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Nimbu Pani', 'category_id' => 7, 'group_id' => 1, 'price' => 50, 'is_active' => 1, 'owner_id' => $ownerId],

            // Salads
            ['name' => 'Kachumber Salad', 'category_id' => 8, 'group_id' => 1, 'price' => 100, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Onion Salad', 'category_id' => 8, 'group_id' => 1, 'price' => 80, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Sprouted Moong Salad', 'category_id' => 8, 'group_id' => 3, 'price' => 120, 'is_active' => 1, 'owner_id' => $ownerId],

            // Tandoori
            ['name' => 'Tandoori Chicken', 'category_id' => 9, 'group_id' => 2, 'price' => 380, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Tandoori Paneer Tikka', 'category_id' => 9, 'group_id' => 1, 'price' => 320, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Tandoori Aloo', 'category_id' => 9, 'group_id' => 1, 'price' => 250, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Tandoori Mushroom', 'category_id' => 9, 'group_id' => 1, 'price' => 280, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Tandoori Fish Tikka', 'category_id' => 9, 'group_id' => 2, 'price' => 420, 'is_active' => 1, 'owner_id' => $ownerId],

            // Seafood
            ['name' => 'Fish Fry', 'category_id' => 10, 'group_id' => 2, 'price' => 350, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Prawn Curry', 'category_id' => 10, 'group_id' => 2, 'price' => 450, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Crab Masala', 'category_id' => 10, 'group_id' => 2, 'price' => 500, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Squid Fry', 'category_id' => 10, 'group_id' => 2, 'price' => 400, 'is_active' => 1, 'owner_id' => $ownerId],

            // More items to reach 300+
            // Appetizers - Veg
            ['name' => 'Dahi Ke Kabab', 'category_id' => 1, 'group_id' => 1, 'price' => 220, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Corn Cheese Balls', 'category_id' => 1, 'group_id' => 1, 'price' => 240, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Mushroom Tikka', 'category_id' => 1, 'group_id' => 1, 'price' => 260, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Gobi Manchurian', 'category_id' => 1, 'group_id' => 1, 'price' => 230, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Paneer 65', 'category_id' => 1, 'group_id' => 1, 'price' => 290, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Veg Cutlet', 'category_id' => 1, 'group_id' => 1, 'price' => 180, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Spring Roll', 'category_id' => 1, 'group_id' => 1, 'price' => 200, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Cheese Garlic Bread', 'category_id' => 1, 'group_id' => 1, 'price' => 250, 'is_active' => 1, 'owner_id' => $ownerId],

            // Appetizers - Non-Veg
            ['name' => 'Mutton Boti Kabab', 'category_id' => 1, 'group_id' => 2, 'price' => 420, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Tangdi Kabab', 'category_id' => 1, 'group_id' => 2, 'price' => 360, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Chicken Malai Kabab', 'category_id' => 1, 'group_id' => 2, 'price' => 340, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Fish Fingers', 'category_id' => 1, 'group_id' => 2, 'price' => 330, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Chilli Chicken', 'category_id' => 1, 'group_id' => 2, 'price' => 310, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Afghani Chicken', 'category_id' => 1, 'group_id' => 2, 'price' => 380, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Reshmi Kabab', 'category_id' => 1, 'group_id' => 2, 'price' => 350, 'is_active' => 1, 'owner_id' => $ownerId],

            // Main Course - Veg
            ['name' => 'Paneer Lababdar', 'category_id' => 3, 'group_id' => 1, 'price' => 360, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Shahi Paneer', 'category_id' => 3, 'group_id' => 1, 'price' => 340, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Dum Aloo', 'category_id' => 3, 'group_id' => 1, 'price' => 290, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Methi Malai Matar', 'category_id' => 3, 'group_id' => 1, 'price' => 310, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Kaju Curry', 'category_id' => 3, 'group_id' => 1, 'price' => 380, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Veg Jalfrezi', 'category_id' => 3, 'group_id' => 1, 'price' => 290, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Gatte ki Sabzi', 'category_id' => 3, 'group_id' => 1, 'price' => 300, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Rajma Masala', 'category_id' => 3, 'group_id' => 1, 'price' => 270, 'is_active' => 1, 'owner_id' => $ownerId],

            // Main Course - Non-Veg
            ['name' => 'Chicken Handi', 'category_id' => 3, 'group_id' => 2, 'price' => 430, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Mutton Rogan Josh', 'category_id' => 3, 'group_id' => 2, 'price' => 470, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Bhuna Gosht', 'category_id' => 3, 'group_id' => 2, 'price' => 460, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Chicken Korma', 'category_id' => 3, 'group_id' => 2, 'price' => 440, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Dhansak', 'category_id' => 3, 'group_id' => 2, 'price' => 450, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Sali Boti', 'category_id' => 3, 'group_id' => 2, 'price' => 480, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Keema Matar', 'category_id' => 3, 'group_id' => 2, 'price' => 400, 'is_active' => 1, 'owner_id' => $ownerId],

            // Breads
            ['name' => 'Roomali Roti', 'category_id' => 4, 'group_id' => 1, 'price' => 60, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Taftan', 'category_id' => 4, 'group_id' => 1, 'price' => 70, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Sheermal', 'category_id' => 4, 'group_id' => 1, 'price' => 80, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Gobi Paratha', 'category_id' => 4, 'group_id' => 1, 'price' => 85, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Mooli Paratha', 'category_id' => 4, 'group_id' => 1, 'price' => 85, 'is_active' => 1, 'owner_id' => $ownerId],

            // Rice
            ['name' => 'Kashmiri Pulao', 'category_id' => 5, 'group_id' => 1, 'price' => 250, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Matar Pulao', 'category_id' => 5, 'group_id' => 1, 'price' => 220, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Tawa Pulao', 'category_id' => 5, 'group_id' => 1, 'price' => 230, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Egg Biryani', 'category_id' => 5, 'group_id' => 2, 'price' => 320, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Fish Biryani', 'category_id' => 5, 'group_id' => 2, 'price' => 480, 'is_active' => 1, 'owner_id' => $ownerId],

            // Desserts
            ['name' => 'Double Ka Meetha', 'category_id' => 6, 'group_id' => 1, 'price' => 180, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Qubani Ka Meetha', 'category_id' => 6, 'group_id' => 1, 'price' => 200, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Malpua', 'category_id' => 6, 'group_id' => 1, 'price' => 150, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Basundi', 'category_id' => 6, 'group_id' => 1, 'price' => 140, 'is_active' => 1, 'owner_id' => $ownerId],

            // Beverages
            ['name' => 'Thandai', 'category_id' => 7, 'group_id' => 1, 'price' => 100, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Kokum Sherbet', 'category_id' => 7, 'group_id' => 1, 'price' => 90, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Sol Kadi', 'category_id' => 7, 'group_id' => 1, 'price' => 80, 'is_active' => 1, 'owner_id' => $ownerId],

            // Chaat Corner
            ['name' => 'Pani Puri', 'category_id' => 1, 'group_id' => 1, 'price' => 100, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Bhel Puri', 'category_id' => 1, 'group_id' => 1, 'price' => 120, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Sev Puri', 'category_id' => 1, 'group_id' => 1, 'price' => 120, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Dahi Puri', 'category_id' => 1, 'group_id' => 1, 'price' => 140, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Ragda Pattice', 'category_id' => 1, 'group_id' => 1, 'price' => 150, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Aloo Chaat', 'category_id' => 1, 'group_id' => 1, 'price' => 130, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Samosa Chaat', 'category_id' => 1, 'group_id' => 1, 'price' => 160, 'is_active' => 1, 'owner_id' => $ownerId],

            // South Indian
            ['name' => 'Idli', 'category_id' => 3, 'group_id' => 1, 'price' => 100, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Vada', 'category_id' => 3, 'group_id' => 1, 'price' => 120, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Masala Dosa', 'category_id' => 3, 'group_id' => 1, 'price' => 180, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Onion Uttapam', 'category_id' => 3, 'group_id' => 1, 'price' => 200, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Rava Dosa', 'category_id' => 3, 'group_id' => 1, 'price' => 200, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Upma', 'category_id' => 3, 'group_id' => 1, 'price' => 150, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Pesarattu', 'category_id' => 3, 'group_id' => 1, 'price' => 180, 'is_active' => 1, 'owner_id' => $ownerId],

            // Indo-Chinese
            ['name' => 'Veg Hakka Noodles', 'category_id' => 3, 'group_id' => 1, 'price' => 250, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Chicken Hakka Noodles', 'category_id' => 3, 'group_id' => 2, 'price' => 300, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Veg Fried Rice', 'category_id' => 5, 'group_id' => 1, 'price' => 240, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Chicken Fried Rice', 'category_id' => 5, 'group_id' => 2, 'price' => 290, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Schezwan Fried Rice', 'category_id' => 5, 'group_id' => 1, 'price' => 260, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Veg Manchurian Gravy', 'category_id' => 3, 'group_id' => 1, 'price' => 280, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Gobi Manchurian Gravy', 'category_id' => 3, 'group_id' => 1, 'price' => 280, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Chilli Paneer Gravy', 'category_id' => 3, 'group_id' => 1, 'price' => 320, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Chilli Chicken Gravy', 'category_id' => 3, 'group_id' => 2, 'price' => 350, 'is_active' => 1, 'owner_id' => $ownerId],

            // Rolls
            ['name' => 'Paneer Tikka Roll', 'category_id' => 1, 'group_id' => 1, 'price' => 200, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Chicken Tikka Roll', 'category_id' => 1, 'group_id' => 2, 'price' => 250, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Mutton Seekh Roll', 'category_id' => 1, 'group_id' => 2, 'price' => 280, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Veg Roll', 'category_id' => 1, 'group_id' => 1, 'price' => 150, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Egg Roll', 'category_id' => 1, 'group_id' => 2, 'price' => 180, 'is_active' => 1, 'owner_id' => $ownerId],

            // Thali
            ['name' => 'Veg Thali', 'category_id' => 3, 'group_id' => 1, 'price' => 350, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Non-Veg Thali', 'category_id' => 3, 'group_id' => 2, 'price' => 450, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Special Thali', 'category_id' => 3, 'group_id' => 1, 'price' => 550, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Fish Thali', 'category_id' => 10, 'group_id' => 2, 'price' => 500, 'is_active' => 1, 'owner_id' => $ownerId],

            // More Tandoori
            ['name' => 'Kalmi Kabab', 'category_id' => 9, 'group_id' => 2, 'price' => 400, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Hariyali Paneer Tikka', 'category_id' => 9, 'group_id' => 1, 'price' => 340, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Achari Paneer Tikka', 'category_id' => 9, 'group_id' => 1, 'price' => 340, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Stuffed Tandoori Aloo', 'category_id' => 9, 'group_id' => 1, 'price' => 280, 'is_active' => 1, 'owner_id' => $ownerId],

            // More Seafood
            ['name' => 'Tandoori Pomfret', 'category_id' => 10, 'group_id' => 2, 'price' => 600, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Garlic Prawns', 'category_id' => 10, 'group_id' => 2, 'price' => 480, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Bombay Duck Fry', 'category_id' => 10, 'group_id' => 2, 'price' => 380, 'is_active' => 1, 'owner_id' => $ownerId],

            // More Desserts
            ['name' => 'Rasgulla', 'category_id' => 6, 'group_id' => 1, 'price' => 100, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Kheer', 'category_id' => 6, 'group_id' => 1, 'price' => 120, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Sponge Rasgulla', 'category_id' => 6, 'group_id' => 1, 'price' => 120, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Fruit Salad with Cream', 'category_id' => 6, 'group_id' => 1, 'price' => 180, 'is_active' => 1, 'owner_id' => $ownerId],
            ['name' => 'Ice Cream', 'category_id' => 6, 'group_id' => 1, 'price' => 100, 'is_active' => 1, 'owner_id' => $ownerId],
        ];

        $categoryIndexToName = [
            1 => 'Appetizers',
            2 => 'Soups',
            3 => 'Main Course',
            4 => 'Breads',
            5 => 'Rice',
            6 => 'Desserts',
            7 => 'Beverages',
            8 => 'Salads',
            9 => 'Tandoori',
            10 => 'Seafood',
        ];

        $groupIndexToName = [
            1 => 'Vegetarian',
            2 => 'Non-Vegetarian',
            3 => 'Vegan',
            4 => 'Gluten-Free',
        ];

        $categoryIds = Category::where('owner_id', $ownerId)->pluck('id', 'name')->toArray();
        $groupIds = Group::where('owner_id', $ownerId)->pluck('id', 'name')->toArray();

        foreach ($items as $itemData) {
            $catName = $categoryIndexToName[$itemData['category_id']] ?? null;
            $grpName = $groupIndexToName[$itemData['group_id']] ?? null;

            $itemData['category_id'] = $catName ? ($categoryIds[$catName] ?? null) : null;
            $itemData['group_id'] = $grpName ? ($groupIds[$grpName] ?? null) : null;
            $itemData['owner_id'] = $ownerId;

            if (!$itemData['category_id'] || !$itemData['group_id']) {
                continue;
            }

            $item = Item::create($itemData);

            if ($item->category_id == ($categoryIds['Main Course'] ?? 0)) {
                Variant::create([
                    'item_id' => $item->id,
                    'name' => 'Half',
                    'price' => (int) round($item->price * 0.5),
                    'is_active' => 1,
                    'owner_id' => $ownerId,
                ]);
                Variant::create([
                    'item_id' => $item->id,
                    'name' => 'Full',
                    'price' => (int) $item->price,
                    'is_active' => 1,
                    'owner_id' => $ownerId,
                ]);
            } elseif ($item->category_id == ($categoryIds['Breads'] ?? 0)) {
                Variant::create([
                    'item_id' => $item->id,
                    'name' => 'Plain',
                    'price' => (int) $item->price,
                    'is_active' => 1,
                    'owner_id' => $ownerId,
                ]);
                Variant::create([
                    'item_id' => $item->id,
                    'name' => 'Butter',
                    'price' => (int) ($item->price + 10),
                    'is_active' => 1,
                    'owner_id' => $ownerId,
                ]);
            } elseif ($item->category_id == ($categoryIds['Appetizers'] ?? 0)) {
                Variant::create([
                    'item_id' => $item->id,
                    'name' => 'Plate',
                    'price' => (int) $item->price,
                    'is_active' => 1,
                    'owner_id' => $ownerId,
                ]);
            } else {
                Variant::create([
                    'item_id' => $item->id,
                    'name' => 'Item',
                    'price' => (int) $item->price,
                    'is_active' => 1,
                    'owner_id' => $ownerId,
                ]);
            }
        }

        
        }
    }
}