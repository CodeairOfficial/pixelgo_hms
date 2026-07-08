<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DemoDataSeeder extends Seeder
{
    const DEMO_EMAIL = 'demo@grandindian.com';
    const DEMO_USER = 'grandindian';

    private $oid;
    private $hids = [];
    private $oids = [];

    private function log($m) { if ($this->command) $this->command->line($m); }

    public function run() { $this->seed(); }

    public function seed()
    {
        $this->log('Cleaning existing demo data first...');
        $this->clean();
        $this->log('Seeding demo data...');
        try {
            $this->createOwner();
            $this->createHotels();
            $this->createOutlets();
            $this->createRooms();
            $this->createGuests();
            $this->createBookings();
            $this->createRestaurant();
            $this->createBar();
            $this->createBanquet();
            $this->createResort();
            $this->createWebsite();
            $this->createStaff();
            $this->createHotelSettings();
            $this->createSubscriptions();
            $this->log("Done! Login: " . self::DEMO_EMAIL . " / password");
        } catch (\Exception $e) {
            $this->log("Failed: " . $e->getMessage());
        }
    }

    public function clean()
    {
        $this->log('Cleaning demo data...');
        $owner = DB::table('owners')->where('email', self::DEMO_EMAIL)->first();
        if (!$owner) { $this->log('No demo data found.'); return; }

        $oid = $owner->id;
        $hids = DB::table('hotels')->where('owner_id', $oid)->pluck('id')->toArray();

        // Delete in reverse dependency order
        $tables = [
            'restaurant_order_payments', 'restaurant_order_items', 'restaurant_orders',
            'restaurant_item_variants', 'restaurant_items', 'restaurant_inventory_items',
            'restaurant_tables', 'restaurant_areas', 'restaurant_groups', 'restaurant_categories',
            'bar_order_items', 'bar_orders', 'bar_items', 'bar_categories', 'bar_tables',
            'event_booking_items', 'event_bookings', 'event_packages', 'event_venues',
            'resort_booking_activities', 'resort_bookings', 'resort_activities', 'resort_packages', 'resort_settings',
            'vendor_website_module_outlets', 'vendor_website_modules', 'vendor_websites',
            'testimonials', 'hotel_features', 'website_faqs',
            'booked_rooms', 'booking_action_histories', 'bookings',
            'rooms', 'room_types',
            'guest_accounts', 'guests',
            'staff',
            'hrm_departments',
            'loyalty_rewards',
            'owner_subscriptions', 'business_plans',
            'hotel_settings',
        ];

        foreach ($tables as $t) {
            try {
                if (!empty($hids)) DB::table($t)->whereIn('hotel_id', $hids)->delete();
                DB::table($t)->where('owner_id', $oid)->delete();
                DB::table($t)->where('vendor_id', $oid)->delete();
            } catch (\Exception $e) {}
        }

        // Clean orphaned staff by demo email pattern
        try { DB::table('staff')->where('email', 'like', '%@grandindian.com')->delete(); } catch (\Exception $e) {}
        // Clean any demo owner by email (catches owner_id changes across failed runs)
        try { DB::table('owners')->where('email', self::DEMO_EMAIL)->delete(); } catch (\Exception $e) {}

        DB::table('hotels')->where('owner_id', $oid)->delete();
        DB::table('business_outlets')->where('owner_id', $oid)->delete();
        DB::table('owners')->where('id', $oid)->delete();

        $this->log('✓ Cleaned!');
    }

    private function createOwner(): bool
    {
        if (DB::table('owners')->where('email', self::DEMO_EMAIL)->exists()) {
            $this->oid = DB::table('owners')->where('email', self::DEMO_EMAIL)->value('id');
            return false; // already exists
        }

        $this->oid = DB::table('owners')->insertGetId([
            'firstname' => 'Vikram', 'lastname' => 'Sharma',
            'username' => self::DEMO_USER, 'email' => self::DEMO_EMAIL,
            'dial_code' => '+91', 'mobile' => '9810098100',
            'country_code' => 'IN',
            'address' => '123 Marine Drive, Mumbai, Maharashtra 400001',
            'password' => Hash::make('password'),
            'status' => 1, 'setup_step' => 5,
            'created_at' => now(), 'updated_at' => now(),
        ]);
        return true;
    }

    private function createHotels()
    {
        $hotels = [
            'hotel' => ['Grand Palace Hotel', 'grand-palace-hotel'],
            'restaurant' => ['Spice Route Restaurant', 'spice-route-restaurant'],
            'bar' => ['SkyLounge Bar', 'skylounge-bar'],
            'banquet' => ['Imperial Banquet Hall', 'imperial-banquet'],
            'resort' => ['Serenity Resort & Spa', 'serenity-resort'],
        ];
        foreach ($hotels as $type => $h) {
            $this->hids[$type] = DB::table('hotels')->insertGetId([
                'owner_id' => $this->oid, 'name' => $h[0], 'slug' => $h[1],
                'business_type' => $type, 'is_default' => ($type === 'hotel'),
                'status' => 1, 'created_at' => now(), 'updated_at' => now(),
            ]);
        }
    }

    private function createOutlets()
    {
        $list = [
            ['m' => 'hotel', 'n' => 'Grand Palace - Marine Drive', 'c' => 'Mumbai', 'a' => 'Marine Drive, South Mumbai'],
            ['m' => 'hotel', 'n' => 'Grand Palace - Bandra', 'c' => 'Mumbai', 'a' => 'Carter Road, Bandra West'],
            ['m' => 'restaurant', 'n' => 'Spice Route - Colaba', 'c' => 'Mumbai', 'a' => 'Colaba Causeway'],
            ['m' => 'restaurant', 'n' => 'Spice Route - Andheri', 'c' => 'Mumbai', 'a' => 'Lokhandwala Complex'],
            ['m' => 'bar', 'n' => 'SkyLounge - Rooftop', 'c' => 'Mumbai', 'a' => 'Nariman Point'],
            ['m' => 'bar', 'n' => 'SkyLounge - Underground', 'c' => 'Mumbai', 'a' => 'Linking Road, Khar'],
            ['m' => 'banquet', 'n' => 'Imperial Banquet - Worli', 'c' => 'Mumbai', 'a' => 'Worli Sea Face'],
            ['m' => 'banquet', 'n' => 'Imperial Banquet - Powai', 'c' => 'Mumbai', 'a' => 'Hiranandani Gardens'],
            ['m' => 'resort', 'n' => 'Serenity Resort - Lonavala', 'c' => 'Lonavala', 'a' => 'Mumbai-Pune Highway'],
            ['m' => 'resort', 'n' => 'Serenity Resort - Alibaug', 'c' => 'Alibaug', 'a' => 'Alibaug Beach Road'],
        ];
        foreach ($list as $o) {
            $this->oids[$o['m']][] = DB::table('business_outlets')->insertGetId([
                'owner_id' => $this->oid, 'module' => $o['m'],
                'name' => $o['n'], 'slug' => Str::slug($o['n']),
                'business_name' => 'The Grand Indian Hospitality Pvt Ltd',
                'email' => strtolower($o['m']) . '@grandindian.com',
                'phone' => '+919810098100', 'city' => $o['c'], 'state' => 'Maharashtra',
                'address' => $o['a'], 'country' => 'India', 'postal_code' => '400001',
                'currency' => 'INR', 'timezone' => 'Asia/Kolkata',
                'hotel_id' => $this->hids[$o['m']] ?? reset($this->hids),
                'is_default' => true, 'is_active' => true,
                'created_at' => now(), 'updated_at' => now(),
            ]);
        }
    }

    private function createRooms()
    {
        $hid = $this->hids['hotel'];
        $oid = $this->oids['hotel'][0] ?? null;
        if (!$hid || !$oid) return;

        $types = [
            ['n' => 'Deluxe Room', 'p' => 5000, 'a' => 2, 'c' => 1, 'd' => 'Elegant room with city view'],
            ['n' => 'Premium Suite', 'p' => 12000, 'a' => 3, 'c' => 2, 'd' => 'Spacious suite with living area'],
            ['n' => 'Executive Room', 'p' => 8000, 'a' => 2, 'c' => 1, 'd' => 'Business-friendly with work desk'],
            ['n' => 'Maharaja Suite', 'p' => 25000, 'a' => 4, 'c' => 2, 'd' => 'Luxury suite with butler service'],
            ['n' => 'Family Room', 'p' => 6500, 'a' => 4, 'c' => 2, 'd' => 'Interconnected rooms for families'],
        ];

        foreach ($types as $rt) {
            $rtId = DB::table('room_types')->insertGetId([
                'owner_id' => $this->oid, 'name' => $rt['n'],
                'hotel_id' => $hid, 'outlet_id' => $oid,
                'daily_price' => $rt['p'], 'total_adult' => $rt['a'], 'total_child' => $rt['c'],
                'description' => $rt['d'], 'status' => 1,
                'created_at' => now(), 'updated_at' => now(),
            ]);
            // 3 rooms per type with unique numbers
            for ($r = 1; $r <= 3; $r++) {
                $rn = '1' . $this->oid . str_pad($r, 2, '0', STR_PAD_LEFT);
                DB::table('rooms')->insertOrIgnore([
                    'room_number' => $rn,
                    'room_type_id' => $rtId, 'owner_id' => $this->oid,
                    'hotel_id' => $hid, 'outlet_id' => $oid, 'status' => 1,
                    'created_at' => now(), 'updated_at' => now(),
                ]);
            }
        }
    }

    private function createGuests()
    {
        $hid = $this->hids['hotel'];
        $g = [
            ['Rajesh Patel', 'rajesh.patel@email.com', '+919876543210', 'national_id'],
            ['Priya Singh', 'priya.singh@email.com', '+919876543211', 'passport'],
            ['Amit Verma', 'amit.verma@email.com', '+919876543212', 'driving_license'],
            ['Sunita Desai', 'sunita.desai@email.com', '+919876543213', 'national_id'],
            ['Vikram Mehta', 'vikram.mehta@email.com', '+919876543214', 'voter_id'],
        ];
        foreach ($g as $x) {
            DB::table('guests')->insert([
                'name' => $x[0], 'email' => $x[1], 'mobile' => $x[2],
                'address' => 'Mumbai, Maharashtra', 'id_proof_type' => $x[3],
                'hotel_id' => $hid, 'module_type' => 'hotel',
                'status' => 1, 'created_at' => now(), 'updated_at' => now(),
            ]);
            $parts = explode(' ', $x[0]);
            DB::table('guest_accounts')->insert([
                'owner_id' => $this->oid, 'hotel_id' => $hid,
                'firstname' => $parts[0], 'lastname' => $parts[1] ?? '',
                'email' => $x[1], 'phone' => $x[2],
                'password' => Hash::make('password'), 'is_active' => true,
                'email_verified_at' => now(), 'created_at' => now(), 'updated_at' => now(),
            ]);
        }
    }

    private function createBookings()
    {
        $hid = $this->hids['hotel'];
        $oid = $this->oids['hotel'][0] ?? null;
        $rooms = DB::table('rooms')->where('owner_id', $this->oid)->where('status', 1)->get();
        $guests = DB::table('guests')->where('hotel_id', $hid)->get();
        if ($rooms->isEmpty() || $guests->isEmpty()) return;

        $bks = [
            [0, '-2d', '+1d', 5000, 2, 15000, 1],
            [1, '-1d', '+2d', 12000, 1, 36000, 1],
            [2, '+5d', '+7d', 8000, 1, 8000, 1],
            [3, '-10d', '-7d', 25000, 1, 75000, 9],
            [4, '-5d', '-3d', 6500, 1, 13000, 3],
        ];

        foreach ($bks as $b) {
            $g = $guests[$b[0]] ?? $guests->first();
            $bn = 'BK' . date('Ymd') . rand(1000, 9999);
            $bid = DB::table('bookings')->insertGetId([
                'booking_number' => $bn, 'guest_id' => $g->id,
                'owner_id' => $this->oid, 'hotel_id' => $hid, 'outlet_id' => $oid,
                'check_in' => now()->modify($b[1])->format('Y-m-d'),
                'check_out' => now()->modify($b[2])->format('Y-m-d'),
                'booking_daily_price' => $b[3], 'tax_charge' => $b[3] * 0.18,
                'paid_amount' => $b[5], 'status' => $b[6],
                'booking_type' => 'daily',
                'contact_info' => json_encode(['name' => $g->name, 'email' => $g->email, 'mobile' => $g->mobile]),
                'created_at' => now(), 'updated_at' => now(),
            ]);
            if (isset($rooms[$b[0]])) {
                DB::table('booked_rooms')->insert([
                    'booking_id' => $bid, 'room_id' => $rooms[$b[0]]->id,
                    'room_type_id' => $rooms[$b[0]]->room_type_id,
                    'hotel_id' => $hid, 'outlet_id' => $oid,
                    'booked_for' => now()->modify($b[1])->format('Y-m-d'),
                    'fare' => $b[3], 'status' => $b[6] != 3 ? 1 : 0,
                    'created_at' => now(), 'updated_at' => now(),
                ]);
            }
        }
    }

    private function createRestaurant()
    {
        $oid = $this->oids['restaurant'][0] ?? null;
        if (!$oid) return;

        $cats = [];
        foreach (['Starters', 'Main Course', 'Breads', 'Rice & Biryani', 'Desserts', 'Beverages'] as $c) {
            $cats[$c] = DB::table('restaurant_categories')->insertGetId([
                'vendor_id' => $this->oid, 'owner_id' => $this->oid, 'outlet_id' => $oid,
                'name' => $c, 'is_active' => true, 'created_at' => now(), 'updated_at' => now(),
            ]);
        }
        $grps = [];
        foreach (['Veg', 'Non-Veg'] as $g) {
            $grps[$g] = DB::table('restaurant_groups')->insertGetId([
                'vendor_id' => $this->oid, 'owner_id' => $this->oid, 'outlet_id' => $oid,
                'name' => $g, 'is_active' => true, 'created_at' => now(), 'updated_at' => now(),
            ]);
        }
        // Areas + Tables
        foreach (['Indoor', 'Outdoor'] as $a) {
            $aid = DB::table('restaurant_areas')->insertGetId([
                'vendor_id' => $this->oid, 'owner_id' => $this->oid, 'outlet_id' => $oid,
                'name' => $a, 'is_active' => true, 'created_at' => now(), 'updated_at' => now(),
            ]);
            for ($t = 1; $t <= 3; $t++) {
                DB::table('restaurant_tables')->insert([
                    'vendor_id' => $this->oid, 'area_id' => $aid, 'owner_id' => $this->oid, 'outlet_id' => $oid,
                    'name' => $a[0] . $t, 'capacity' => 4, 'is_active' => true,
                    'created_at' => now(), 'updated_at' => now(),
                ]);
            }
        }

        // Menu items
        $items = [
            ['Paneer Tikka', 'Starters', 'Veg', 350],
            ['Chicken Tikka', 'Starters', 'Non-Veg', 380],
            ['Butter Chicken', 'Main Course', 'Non-Veg', 420],
            ['Paneer Butter Masala', 'Main Course', 'Veg', 380],
            ['Dal Makhani', 'Main Course', 'Veg', 280],
            ['Chicken Biryani', 'Rice & Biryani', 'Non-Veg', 400],
            ['Butter Naan', 'Breads', 'Veg', 60],
            ['Garlic Naan', 'Breads', 'Veg', 80],
            ['Gulab Jamun', 'Desserts', 'Veg', 120],
            ['Masala Chai', 'Beverages', 'Veg', 40],
        ];
        $iids = [];
        foreach ($items as $x) {
            $iids[] = DB::table('restaurant_items')->insertGetId([
                'vendor_id' => $this->oid, 'owner_id' => $this->oid, 'outlet_id' => $oid,
                'category_id' => $cats[$x[1]], 'group_id' => $grps[$x[2]],
                'name' => $x[0], 'price' => $x[3], 'is_active' => true,
                'created_at' => now(), 'updated_at' => now(),
            ]);
        }

        // Sample orders
        foreach ([[0, 3, 6, 9], [1, 2, 7]] as $oi => $ixs) {
            $st = 0;
            foreach ($ixs as $ix) if (isset($items[$ix])) $st += $items[$ix][3];
            $ordId = DB::table('restaurant_orders')->insertGetId([
                'vendor_id' => $this->oid, 'outlet_id' => $oid,
                'mode' => $oi == 0 ? 'dine_in' : 'room_delivery',
                'status' => 'open', 'guest_name' => ['Rahul Kapoor', 'Room 304'][$oi],
                'subtotal' => $st, 'tax_total' => round($st * 0.18, 2),
                'grand_total' => round($st * 1.18, 2),
                'created_at' => now(), 'updated_at' => now(),
            ]);
            foreach ($ixs as $ix) {
                if (isset($items[$ix]) && isset($iids[$ix])) {
                    DB::table('restaurant_order_items')->insert([
                        'order_id' => $ordId, 'item_id' => $iids[$ix],
                        'qty' => 1, 'price' => $items[$ix][3], 'total' => $items[$ix][3],
                        'created_at' => now(), 'updated_at' => now(),
                    ]);
                }
            }
        }
    }

    private function createBar()
    {
        $oid = $this->oids['bar'][0] ?? null;
        if (!$oid) return;

        foreach (['Whisky', 'Vodka', 'Rum', 'Beer', 'Cocktails'] as $c) {
            DB::table('bar_categories')->insert([
                'owner_id' => $this->oid, 'name' => $c, 'status' => 1,
                'created_at' => now(), 'updated_at' => now(),
            ]);
        }
        foreach (['Bar-01', 'Bar-02', 'Bar-03', 'Lounge-01', 'VIP-01'] as $bt) {
            DB::table('bar_tables')->insert([
                'owner_id' => $this->oid, 'name' => $bt,
                'capacity' => str_contains($bt, 'VIP') ? 8 : 4, 'status' => 1,
                'created_at' => now(), 'updated_at' => now(),
            ]);
        }
        $items = [
            ['Johnnie Walker Black', 'Whisky', 500], ['Absolut Vodka', 'Vodka', 350],
            ['Old Monk', 'Rum', 200], ['Kingfisher Premium', 'Beer', 200],
            ['Mojito', 'Cocktails', 450],
        ];
        foreach ($items as $x) {
            DB::table('bar_items')->insert([
                'owner_id' => $this->oid, 'name' => $x[0], 'category' => $x[1],
                'price' => $x[2], 'stock_qty' => 50, 'status' => 1,
                'created_at' => now(), 'updated_at' => now(),
            ]);
        }
    }

    private function createBanquet()
    {
        $hid = $this->hids['banquet'];
        $oid = $this->oids['banquet'][0] ?? null;
        if (!$hid || !$oid) return;

        $venues = [
            ['Grand Ballroom', 500, 150000], ['Crystal Hall', 200, 75000],
            ['Garden Lawn', 800, 200000],
        ];
        foreach ($venues as $v) {
            $vid = DB::table('event_venues')->insertGetId([
                'owner_id' => $this->oid, 'hotel_id' => $hid, 'outlet_id' => $oid,
                'name' => $v[0], 'capacity' => $v[1], 'daily_price' => $v[2],
                'hourly_price' => intval($v[2] / 8), 'status' => 1,
                'created_at' => now(), 'updated_at' => now(),
            ]);
        }

        $pkgs = [
            ['Wedding Silver', 500000, 'Basic decoration, veg menu for 200'],
            ['Wedding Gold', 800000, 'Premium decoration, mixed menu for 300'],
            ['Corporate Event', 100000, 'Conference setup for 50 guests'],
        ];
        $pids = [];
        foreach ($pkgs as $p) {
            $pids[] = DB::table('event_packages')->insertGetId([
                'owner_id' => $this->oid, 'hotel_id' => $hid,
                'name' => $p[0], 'description' => $p[2], 'price' => $p[1], 'status' => 1,
                'created_at' => now(), 'updated_at' => now(),
            ]);
        }

        DB::table('event_bookings')->insert([
            'owner_id' => $this->oid, 'hotel_id' => $hid, 'outlet_id' => $oid,
            'venue_id' => $vid, 'package_id' => $pids[1],
            'event_name' => 'Sharma-Patel Wedding', 'guest_name' => 'Ravi Sharma',
            'event_date' => now()->addDays(30)->format('Y-m-d'), 'guest_count' => 300,
            'hall_price' => 150000, 'subtotal' => 800000, 'tax' => 800000 * 0.18,
            'total_amount' => 800000 * 1.18, 'paid_amount' => 200000, 'status' => 'confirmed',
            'booking_number' => 'EVT' . date('Ymd') . rand(10, 99),
            'created_at' => now(), 'updated_at' => now(),
        ]);
    }

    private function createResort()
    {
        $hid = $this->hids['resort'];
        $oid = $this->oids['resort'][0] ?? null;
        if (!$hid || !$oid) return;

        DB::table('resort_settings')->insert([
            'owner_id' => $this->oid, 'hotel_id' => $hid,
            'resort_name' => 'Serenity Resort & Spa',
            'description' => 'Luxury resort in Lonavala hills',
            'resort_type' => 'mixed',
            'tax_name' => 'GST', 'tax_percentage' => 18.00,
            'contact_phone' => '+919810098100', 'contact_email' => 'resort@grandindian.com',
            'address' => 'Mumbai-Pune Highway, Lonavala',
            'created_at' => now(), 'updated_at' => now(),
        ]);

        $pkgs = [
            ['Day Outing', 'day_outing', 2500, 'Pool, breakfast, lunch'],
            ['Overnight Deluxe', 'overnight', 8000, '1 night, all meals, pool'],
            ['Weekend Getaway', 'overnight', 20000, '2 nights, spa, activities'],
        ];
        $pids = [];
        foreach ($pkgs as $p) {
            $pids[] = DB::table('resort_packages')->insertGetId([
                'owner_id' => $this->oid, 'hotel_id' => $hid, 'outlet_id' => $oid,
                'name' => $p[0], 'type' => $p[1], 'price' => $p[2],
                'description' => $p[3], 'inclusions' => '["Meals","Pool","Parking"]',
                'status' => 1, 'created_at' => now(), 'updated_at' => now(),
            ]);
        }
        foreach (['Swimming', 'Trekking', 'Spa Aromatherapy'] as $a) {
            DB::table('resort_activities')->insert([
                'owner_id' => $this->oid, 'hotel_id' => $hid, 'outlet_id' => $oid,
                'name' => $a, 'type' => $a === 'Swimming' ? 'free' : 'paid',
                'price' => $a === 'Spa Aromatherapy' ? 2000 : 0,
                'status' => 1, 'created_at' => now(), 'updated_at' => now(),
            ]);
        }
        $bn = 'RST' . date('Ymd') . rand(10, 99);
        DB::table('resort_bookings')->insert([
            'booking_number' => $bn,
            'owner_id' => $this->oid, 'hotel_id' => $hid, 'outlet_id' => $oid,
            'resort_package_id' => $pids[1],
            'date' => now()->addDays(10)->format('Y-m-d'),
            'total_adults' => 2, 'total_kids' => 0,
            'total_amount' => 8000, 'tax_amount' => 8000 * 0.18,
            'paid_amount' => 8800, 'payment_method' => 'razorpay', 'payment_status' => 'paid',
            'status' => 1, 'guest_name' => 'Sandeep Joshi', 'source' => 'dashboard',
            'created_at' => now(), 'updated_at' => now(),
        ]);
    }

    private function createWebsite()
    {
        if (DB::table('vendor_websites')->where('owner_id', $this->oid)->exists()) return;
        $hid = $this->hids['hotel'];
        $wid = DB::table('vendor_websites')->insertGetId([
            'owner_id' => $this->oid, 'hotel_id' => $hid,
            'website_type' => 'unified', 'template_id' => 1,
            'domain_type' => 'subdomain', 'subdomain' => 'grandindian',
            'is_domain_verified' => true, 'is_active' => true,
            'seo_title' => 'The Grand Indian Hospitality',
            'seo_description' => 'Luxury hotels, fine dining, premium bars, banquet halls, and resorts',
            'primary_color' => '#1a237e', 'secondary_color' => '#ff6f00',
            'allow_guest_booking' => true, 'enable_testimonials' => true, 'enable_chat' => true,
            'created_at' => now(), 'updated_at' => now(),
        ]);

        foreach (['hotel', 'restaurant', 'bar', 'banquet', 'resort'] as $i => $m) {
            $mid = DB::table('vendor_website_modules')->insertGetId([
                'website_id' => $wid, 'module' => $m,
                'hotel_id' => $this->hids[$m] ?? $hid,
                'is_active' => true, 'sort_order' => $i,
                'section_name' => ucfirst($m), 'section_slug' => $m,
                'created_at' => now(), 'updated_at' => now(),
            ]);
            if (isset($this->oids[$m])) {
                foreach ($this->oids[$m] as $oi => $oid2) {
                    DB::table('vendor_website_module_outlets')->insert([
                        'website_module_id' => $mid, 'outlet_id' => $oid2,
                        'is_primary' => $oi === 0, 'sort_order' => $oi,
                        'created_at' => now(), 'updated_at' => now(),
                    ]);
                }
            }
        }

        foreach (['Free WiFi', '24/7 Room Service', 'Swimming Pool', 'Spa & Wellness'] as $f) {
            DB::table('hotel_features')->insert([
                'owner_id' => $this->oid, 'hotel_id' => $hid,
                'name' => $f, 'position' => 0, 'is_active' => true,
                'created_at' => now(), 'updated_at' => now(),
            ]);
        }
        foreach ([['Anjali M.', 5, 'Exceptional service!'], ['Rajiv S.', 4, 'Best butter chicken ever!']] as $t) {
            DB::table('testimonials')->insert([
                'owner_id' => $this->oid, 'hotel_id' => $hid,
                'guest_name' => $t[0], 'rating' => $t[1], 'review_text' => $t[2], 'is_approved' => true,
                'created_at' => now(), 'updated_at' => now(),
            ]);
        }
        foreach ([['Check-in time?', '12:00 PM'], ['Parking available?', 'Yes, free valet.']] as $f) {
            DB::table('website_faqs')->insert([
                'owner_id' => $this->oid, 'hotel_id' => $hid,
                'question' => $f[0], 'answer' => $f[1], 'position' => 0, 'is_active' => true,
                'created_at' => now(), 'updated_at' => now(),
            ]);
        }
    }

    private function createStaff()
    {
        foreach ([
            ['Ramesh Kumar', 'ramesh.k@grandindian.com', '+91981001001', 'Front Desk', 'Manager', 35000],
            ['Deepak Sharma', 'deepak.s@grandindian.com', '+91981001003', 'Kitchen', 'Head Chef', 60000],
            ['Lakshmi Nair', 'lakshmi.n@grandindian.com', '+91981001004', 'Restaurant', 'Captain', 28000],
        ] as $s) {
            DB::table('staff')->insert([
                'owner_id' => $this->oid, 'name' => $s[0], 'email' => $s[1], 'phone' => $s[2],
                'department' => $s[3], 'position' => $s[4], 'salary' => $s[5],
                'hire_date' => '2024-01-15', 'status' => 1,
                'created_at' => now(), 'updated_at' => now(),
            ]);
        }
        foreach (['Front Desk', 'Housekeeping', 'Kitchen', 'Security'] as $d) {
            DB::table('hrm_departments')->insert([
                'owner_id' => $this->oid, 'hotel_id' => 0,
                'department_name' => $d, 'status' => 1,
                'created_at' => now(), 'updated_at' => now(),
            ]);
        }
    }

    private function createHotelSettings()
    {
        foreach ($this->hids as $m => $hid) {
            DB::table('hotel_settings')->insert([
                'owner_id' => $this->oid, 'hotel_id' => $hid,
                'latitude' => '19.0760', 'longitude' => '72.8777',
                'checkin_time' => '12:00:00', 'checkout_time' => '11:00:00',
                'guest_site_enabled' => true,
                'created_at' => now(), 'updated_at' => now(),
            ]);
        }
    }

    private function createSubscriptions()
    {
        foreach (['Hotel Pro', 'Restaurant Pro', 'Bar Pro', 'Banquet Pro', 'Resort Pro'] as $n) {
            $pid = DB::table('business_plans')->insertGetId([
                'name' => $n, 'base_price' => 999, 'additional_outlet_price' => 499,
                'billing_cycle' => 'monthly', 'status' => 1,
                'created_at' => now(), 'updated_at' => now(),
            ]);
            DB::table('owner_subscriptions')->insert([
                'owner_id' => $this->oid, 'business_plan_id' => $pid,
                'outlets' => 2, 'price' => 1498,
                'expires_at' => now()->addYear(), 'status' => 1,
                'created_at' => now(), 'updated_at' => now(),
            ]);
        }
    }
}
