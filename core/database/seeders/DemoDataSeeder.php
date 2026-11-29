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

    /**
     * Group 10 (W72): the demo password used to be the hardcoded,
     * publicly-known string 'password', printed in the seeder log and
     * in the admin panel's success response. It now comes from the
     * DEMO_PASSWORD env var; when unset, each seed generates one
     * random password (memoised for the run, so the owner and staff
     * accounts share it). Set DEMO_PASSWORD in .env and re-seed for a
     * known demo login. The password is never printed anywhere.
     */
    private static ?string $demoPassword = null;

    private static function demoPassword(): string
    {
        if (self::$demoPassword === null) {
            self::$demoPassword = (string) (env('DEMO_PASSWORD') ?: Str::random(16));
        }
        return self::$demoPassword;
    }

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
            $this->createWebsiteExtras();
            $this->createGuestExtras();
            $this->createRestaurantExtras();
            $this->createBarExtras();
            $this->createBanquetExtras();
            $this->createResortExtras();
            $this->createPricing();
            $this->createMoreStaff();
            $this->createParking();
            $this->createHousekeeping();
            $this->createDayShifts();
            $this->createSupportTickets();
            $this->createLoyaltyExtras();
            $this->createPOS();
            $this->createBusinessSettings();
            $this->createMisc();
            $this->createExtendedHRM();
            $this->createDutyRoster();
            $this->createTransport();
            $this->createNotifications();
            $this->createCronAndLogs();
            $this->createLaundry();
            $this->createCleaning();
            $this->createMaintenance();
            $this->createChannelAndExcise();
            $this->createDigitalKeys();
            $this->createDepositsAndTransactions();
            $this->createFeaturePurchases();
            $this->createRecommendations();
            $this->createReportsAndAlerts();
            $this->createWhatsApp();
            $this->createCurrencyRates();
            $this->createChangelogViews();
            $this->createNewsletter();
            $this->log("Done! Demo owner: " . self::DEMO_EMAIL . " (password from DEMO_PASSWORD env, or randomly generated — set DEMO_PASSWORD and re-seed for a known login)");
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
            'restaurant_inventory_movements', 'restaurant_suppliers', 'restaurant_purchases',
            'restaurant_purchase_items', 'restaurant_waste_logs', 'restaurant_damages',
            'restaurant_tables', 'restaurant_areas', 'restaurant_groups', 'restaurant_categories',
            'bar_order_items', 'bar_orders', 'bar_stock_logs', 'bar_variants', 'bar_items', 'bar_categories', 'bar_tables',
            'event_booking_items', 'event_bookings', 'event_packages', 'event_venues', 'banquet_bookings',
            'resort_booking_activities', 'resort_bookings', 'resort_activities', 'resort_packages', 'resort_settings',
            'vendor_website_module_outlets', 'vendor_website_modules', 'vendor_websites',
            'testimonials', 'hotel_features', 'website_faqs', 'website_pages', 'website_sliders', 'slider_images', 'website_brands',
            'booked_rooms', 'booking_action_histories', 'bookings',
            'rooms', 'room_types',
            'guest_accounts', 'guest_preferences', 'guest_wishlist', 'guest_companions', 'guests',
            'pos_sale_items', 'pos_sales',
            'parking_vehicles', 'parking_slots', 'parking_zones',
            'hk_task_checklists', 'housekeeping_tasks', 'hk_products',
            'day_shifts', 'duty_rosters',
            'seasonal_pricing_rules', 'demand_pricing_rules', 'discount_rules', 'corporate_rates',
            'staff', 'hrm_departments', 'hrm_positions', 'hrm_holidays', 'hrm_leave_types',
            'loyalty_point_histories', 'loyalty_redemptions', 'loyalty_rewards',
            'support_messages', 'support_tickets',
            'owner_subscriptions', 'business_plans',
            'website_analytics', 'webhook_deliveries', 'webhook_event_logs', 'webhooks',
            'owner_logins', 'owner_payment_gateways', 'owner_notifications',
            'currency_configurations', 'outlet_business_settings', 'owner_business_settings',
            'dr_assigned_rosters', 'dr_rosters', 'dr_shifts',
            'transport_bookings', 'transport_vehicles', 'transport_drivers',
            'tf_vehicle_bookings', 'tf_vehicle_details', 'tf_flight_details',
            'hrm_employee_salary_payment', 'hrm_employee_salary_setup', 'hrm_salary_setup_header', 'hrm_salary_sheet_generate',
            'hrm_salary_types', 'hrm_weekly_holidays', 'hrm_emp_attendance', 'hrm_employee_history', 'hrm_employee_performance',
            'hrm_grand_loans', 'hrm_loan_installments', 'hrm_attendances', 'hrm_leaves', 'hrm_leave_applications', 'hrm_payrolls', 'hrm_payroll_holidays',
            'laundry_orders', 'hk_laundry_order_items', 'hk_laundry_orders',
            'cleaning_workflows',
            'maintenance_tickets',
            'in_app_chat_messages',
            'cp_bookings', 'cp_slots', 'cp_settings', 'cp_vehicle_types', 'cp_zones',
            'reminder_notifications',
            'wa_settings',
            'digital_key_access_logs', 'digital_key_shares', 'digital_keys',
            'excise_stock_registers', 'e_invoice_logs',
            'restaurant_order_channels',
            'recommendation_feedback', 'recommendation_models', 'recommendation_training_data', 'recommendations',
            'feature_purchase_logs', 'owner_features',
            'deposits', 'transactions', 'withdrawals',
            'notification_logs', 'notification_templates',
            'custom_report_templates', 'custom_saved_reports', 'report_schedules',
            'pricing_logs',
            'cyber_decimal_logs', 'update_logs',
            'cron_jobs', 'cron_job_logs', 'cron_schedules',
            'upselling_opportunities',
            'mobile_checkin_checkout_logs', 'device_tokens',
            'reminder_notifications',
            'owner_password_resets',
            'changelog_views',
            'subscribers', 'newsletter_subscribers', 'site_newsletter_subscribers',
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
            'password' => Hash::make(self::demoPassword()),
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
                'password' => Hash::make(self::demoPassword()), 'is_active' => true,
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
                'owner_id' => $this->oid, 'outlet_id' => $oid, 'name' => $c, 'status' => 1,
                'created_at' => now(), 'updated_at' => now(),
            ]);
        }
        foreach (['Bar-01', 'Bar-02', 'Bar-03', 'Lounge-01', 'VIP-01'] as $bt) {
            DB::table('bar_tables')->insert([
                'owner_id' => $this->oid, 'outlet_id' => $oid, 'name' => $bt,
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
                'owner_id' => $this->oid, 'outlet_id' => $oid, 'name' => $x[0], 'category' => $x[1],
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
        $countryId = DB::table('countries')->value('id') ?? 101;
        $cityId = DB::table('cities')->value('id') ?? 1;
        $locationId = DB::table('locations')->value('id') ?? 1;
        $names = ['hotel' => 'Grand Palace Hotel', 'restaurant' => 'Spice Route', 'bar' => 'SkyLounge Bar', 'banquet' => 'Imperial Banquet', 'resort' => 'Serenity Resort'];

        foreach ($this->hids as $m => $hid) {
            DB::table('hotel_settings')->insert([
                'owner_id' => $this->oid,
                'hotel_id' => $hid,
                'name' => $names[$m] ?? 'Grand Indian',
                'star_rating' => $m === 'hotel' ? 5 : ($m === 'resort' ? 4 : 3),
                'country_id' => $countryId,
                'city_id' => $cityId,
                'location_id' => $locationId,
                'latitude' => 19.0760,
                'longitude' => 72.8777,
                'hotel_address' => 'Mumbai, Maharashtra, India',
                'tax_name' => 'GST',
                'gstin' => '27AABCG1234M1Z0',
                'tax_percentage' => 18.00,
                'checkin_time' => '12:00:00',
                'checkout_time' => '11:00:00',
                'cancellation_policy' => 'Free cancellation up to 24 hours before check-in.',
                'guest_site_enabled' => true,
                'landing_page_enabled' => true,
                'guest_restaurant_enabled' => true,
                'kyc_required_for_booking' => false,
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

    // ====== EXTRA TABLES ======

    private function createWebsiteExtras()
    {
        try {
            $hid = $this->hids['hotel'];
            // Slider
            $sid = DB::table('website_sliders')->insertGetId(['owner_id' => $this->oid, 'hotel_id' => $hid, 'name' => 'Hero Slider', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()]);
            DB::table('slider_images')->insert(['slider_id' => $sid, 'title' => 'Grand Palace', 'description' => 'Luxury Stay in Mumbai', 'position' => 0, 'created_at' => now(), 'updated_at' => now()]);
            // Pages
            DB::table('website_pages')->insert(['owner_id' => $this->oid, 'hotel_id' => $hid, 'title' => 'About Us', 'slug' => 'about-us-' . $this->oid, 'content' => '<p>Grand Indian Hospitality</p>', 'is_published' => true, 'created_at' => now(), 'updated_at' => now()]);
            // Brands
            DB::table('website_brands')->insert(['owner_id' => $this->oid, 'hotel_id' => $hid, 'name' => 'Taj Hotels', 'position' => 0, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()]);
        } catch (\Exception $e) {}
    }

    private function createGuestExtras()
    {
        try {
            $guests = DB::table('guests')->whereIn('email', ['rajesh.patel@email.com', 'priya.singh@email.com'])->pluck('id');
            foreach ($guests as $gid) {
                DB::table('guest_preferences')->insertOrIgnore(['guest_id' => $gid, 'preferred_room_type' => 'Deluxe', 'smoking' => false, 'created_at' => now(), 'updated_at' => now()]);
                DB::table('guest_wishlist')->insertOrIgnore(['guest_account_id' => $gid, 'room_type_id' => DB::table('room_types')->where('owner_id', $this->oid)->value('id'), 'created_at' => now(), 'updated_at' => now()]);
            }
            DB::table('guest_companions')->insert(['guest_id' => $guests->first(), 'name' => 'Anita Patel', 'relation' => 'Spouse', 'mobile' => '+91981001111', 'created_at' => now(), 'updated_at' => now()]);
        } catch (\Exception $e) {}
    }

    private function createRestaurantExtras()
    {
        try {
            $oid = $this->oids['restaurant'][0] ?? null; if (!$oid) return;
            $itemId = DB::table('restaurant_items')->where('vendor_id', $this->oid)->value('id');
            if ($itemId) {
                DB::table('restaurant_item_variants')->insert(['item_id' => $itemId, 'name' => 'Half Plate', 'price' => 200, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()]);
            }
            DB::table('restaurant_inventory_items')->insert(['vendor_id' => $this->oid, 'name' => 'Chicken Breast', 'unit' => 'kg', 'opening_qty' => 50, 'current_qty' => 35, 'cost_price' => 300, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()]);
            DB::table('restaurant_inventory_movements')->insert(['vendor_id' => $this->oid, 'inventory_item_id' => DB::table('restaurant_inventory_items')->where('vendor_id', $this->oid)->value('id'), 'qty' => -2, 'type' => 'consumption', 'created_at' => now(), 'updated_at' => now()]);
            DB::table('restaurant_suppliers')->insert(['vendor_id' => $this->oid, 'name' => 'Mumbai Fresh Produce', 'contact' => '+91982001111', 'created_at' => now(), 'updated_at' => now()]);
            DB::table('restaurant_purchases')->insert(['vendor_id' => $this->oid, 'supplier_id' => DB::table('restaurant_suppliers')->where('vendor_id', $this->oid)->value('id'), 'invoice_no' => 'INV-001', 'total' => 5000, 'created_at' => now(), 'updated_at' => now()]);
        } catch (\Exception $e) {}
    }

    private function createBarExtras()
    {
        try {
            $oid = $this->oids['bar'][0] ?? null;
            $itemId = DB::table('bar_items')->where('owner_id', $this->oid)->value('id');
            if ($itemId) {
                DB::table('bar_variants')->insert(['item_id' => $itemId, 'name' => '60ml Peg', 'price' => 300, 'status' => 1, 'created_at' => now(), 'updated_at' => now(), 'outlet_id' => $oid]);
                DB::table('bar_stock_logs')->insert(['item_id' => $itemId, 'qty' => -1, 'type' => 'sale', 'created_at' => now(), 'updated_at' => now(), 'outlet_id' => $oid]);
            }
        } catch (\Exception $e) {}
    }

    private function createBanquetExtras()
    {
        try {
            $booking = DB::table('event_bookings')->where('owner_id', $this->oid)->first();
            if ($booking) {
                DB::table('event_booking_items')->insert(['event_booking_id' => $booking->id, 'name' => 'DJ Service', 'qty' => 1, 'unit_price' => 25000, 'total_price' => 25000, 'created_at' => now(), 'updated_at' => now()]);
            }
            DB::table('banquet_bookings')->insert(['owner_id' => $this->oid, 'event_name' => 'Corporate Dinner', 'event_type' => 'corporate', 'event_date' => now()->addDays(45)->format('Y-m-d'), 'guest_count' => 100, 'contact_person' => 'Vivek Shah', 'contact_phone' => '+91981002222', 'status' => 1, 'created_at' => now(), 'updated_at' => now()]);
        } catch (\Exception $e) {}
    }

    private function createResortExtras()
    {
        try {
            $booking = DB::table('resort_bookings')->where('owner_id', $this->oid)->first();
            $activity = DB::table('resort_activities')->where('owner_id', $this->oid)->first();
            if ($booking && $activity) {
                DB::table('resort_booking_activities')->insert(['resort_booking_id' => $booking->id, 'resort_activity_id' => $activity->id, 'qty' => 2, 'unit_price' => $activity->price, 'total_price' => $activity->price * 2, 'created_at' => now(), 'updated_at' => now()]);
            }
        } catch (\Exception $e) {}
    }

    private function createPricing()
    {
        try {
            $hid = $this->hids['hotel'];
            DB::table('seasonal_pricing_rules')->insert(['owner_id' => $this->oid, 'hotel_id' => $hid, 'name' => 'Diwali Special', 'start_date' => now()->addMonths(3)->startOfMonth(), 'end_date' => now()->addMonths(3)->endOfMonth(), 'multiplier' => 1.5, 'status' => 1, 'created_at' => now(), 'updated_at' => now()]);
            DB::table('demand_pricing_rules')->insert(['owner_id' => $this->oid, 'hotel_id' => $hid, 'name' => 'High Demand', 'occupancy_threshold' => 80, 'multiplier' => 1.2, 'status' => 1, 'created_at' => now(), 'updated_at' => now()]);
            DB::table('discount_rules')->insert(['owner_id' => $this->oid, 'name' => 'Early Bird 10%', 'discount_percent' => 10, 'days_before_checkin' => 30, 'status' => 1, 'created_at' => now(), 'updated_at' => now()]);
            DB::table('corporate_rates')->insert(['owner_id' => $this->oid, 'hotel_id' => $hid, 'company_name' => 'Infosys Ltd', 'discount_percent' => 15, 'status' => 1, 'created_at' => now(), 'updated_at' => now()]);
        } catch (\Exception $e) {}
    }

    private function createMoreStaff()
    {
        try {
            DB::table('hrm_positions')->insert(['owner_id' => $this->oid, 'hotel_id' => 0, 'position_name' => 'F&B Manager', 'created_at' => now(), 'updated_at' => now()]);
            DB::table('hrm_holidays')->insert(['owner_id' => $this->oid, 'title' => 'Diwali', 'date' => now()->addMonths(3)->format('Y-m-d'), 'created_at' => now(), 'updated_at' => now()]);
            DB::table('hrm_leave_types')->insert(['owner_id' => $this->oid, 'name' => 'Casual Leave', 'days' => 12, 'created_at' => now(), 'updated_at' => now()]);
            DB::table('duty_rosters')->insert(['owner_id' => $this->oid, 'name' => 'Front Desk Morning', 'created_at' => now(), 'updated_at' => now()]);
        } catch (\Exception $e) {}
    }

    private function createParking()
    {
        try {
            $hid = $this->hids['hotel'];
            $zid = DB::table('parking_zones')->insertGetId(['owner_id' => $this->oid, 'hotel_id' => $hid, 'name' => 'Basement Parking', 'total_slots' => 50, 'created_at' => now(), 'updated_at' => now()]);
            DB::table('parking_slots')->insert(['zone_id' => $zid, 'slot_number' => 'B-101', 'is_occupied' => false, 'created_at' => now(), 'updated_at' => now()]);
            DB::table('parking_vehicles')->insert(['zone_id' => $zid, 'slot_id' => DB::table('parking_slots')->where('zone_id', $zid)->value('id'), 'vehicle_number' => 'MH01AB1234', 'vehicle_type' => 'car', 'entry_time' => now()->subHours(2), 'created_at' => now(), 'updated_at' => now()]);
        } catch (\Exception $e) {}
    }

    private function createHousekeeping()
    {
        try {
            DB::table('hk_products')->insert(['owner_id' => $this->oid, 'name' => 'Linen Spray', 'stock' => 100, 'created_at' => now(), 'updated_at' => now()]);
            $tid = DB::table('housekeeping_tasks')->insertGetId(['owner_id' => $this->oid, 'hotel_id' => $this->hids['hotel'], 'room_id' => DB::table('rooms')->where('owner_id', $this->oid)->value('id'), 'task_type' => 'cleaning', 'status' => 'pending', 'created_at' => now(), 'updated_at' => now()]);
            DB::table('hk_task_checklists')->insert(['task_id' => $tid, 'item' => 'Change bedsheets', 'is_done' => false, 'created_at' => now(), 'updated_at' => now()]);
        } catch (\Exception $e) {}
    }

    private function createDayShifts()
    {
        try {
            DB::table('day_shifts')->insert(['owner_id' => $this->oid, 'hotel_id' => $this->hids['hotel'], 'shift_name' => 'Morning Shift', 'start_time' => '06:00', 'end_time' => '14:00', 'status' => 1, 'created_at' => now(), 'updated_at' => now()]);
        } catch (\Exception $e) {}
    }

    private function createSupportTickets()
    {
        try {
            $tid = DB::table('support_tickets')->insertGetId(['owner_id' => $this->oid, 'name' => 'Demo Vendor', 'email' => self::DEMO_EMAIL, 'subject' => 'Setup Assistance', 'ticket' => 'TKT-001', 'status' => 0, 'created_at' => now(), 'updated_at' => now()]);
            DB::table('support_messages')->insert(['support_ticket_id' => $tid, 'message' => 'Need help with restaurant POS setup', 'created_at' => now(), 'updated_at' => now()]);
        } catch (\Exception $e) {}
    }

    private function createLoyaltyExtras()
    {
        try {
            $guestId = DB::table('guests')->where('email', 'rajesh.patel@email.com')->value('id');
            if ($guestId) {
                DB::table('loyalty_point_histories')->insert(['user_id' => $guestId, 'points' => 500, 'type' => 'earned', 'description' => 'Welcome bonus', 'created_at' => now(), 'updated_at' => now()]);
                $rewardId = DB::table('loyalty_rewards')->first()?->id;
                if ($rewardId) DB::table('loyalty_redemptions')->insert(['user_id' => $guestId, 'reward_id' => $rewardId, 'points_used' => 100, 'status' => 'pending', 'created_at' => now(), 'updated_at' => now()]);
            }
        } catch (\Exception $e) {}
    }

    private function createPOS()
    {
        try {
            $oid = $this->oids['restaurant'][0] ?? null; if (!$oid) return;
            $sid = DB::table('pos_sales')->insertGetId(['outlet_id' => $oid, 'total' => 1200, 'payment_method' => 'cash', 'created_at' => now(), 'updated_at' => now()]);
            $itemId = DB::table('restaurant_items')->where('vendor_id', $this->oid)->value('id');
            if ($itemId) DB::table('pos_sale_items')->insert(['sale_id' => $sid, 'item_id' => $itemId, 'name' => 'Butter Chicken', 'qty' => 2, 'price' => 420, 'total' => 840, 'created_at' => now(), 'updated_at' => now()]);
        } catch (\Exception $e) {}
    }

    private function createBusinessSettings()
    {
        try {
            foreach (['hotel', 'restaurant'] as $m) {
                DB::table('owner_business_settings')->insertOrIgnore(['owner_id' => $this->oid, 'module' => $m, 'business_name' => 'Grand Indian ' . ucfirst($m), 'email' => $m . '@grandindian.com', 'phone' => '+919810098100', 'created_at' => now(), 'updated_at' => now()]);
            }
            $oid = $this->oids['hotel'][0] ?? null;
            if ($oid) DB::table('outlet_business_settings')->insertOrIgnore(['outlet_id' => $oid, 'key' => 'tax_inclusive', 'value' => '1', 'created_at' => now(), 'updated_at' => now()]);
        } catch (\Exception $e) {}
    }

    private function createMisc()
    {
        try {
            DB::table('owner_logins')->insert(['owner_id' => $this->oid, 'ip' => '127.0.0.1', 'created_at' => now(), 'updated_at' => now()]);
            DB::table('owner_payment_gateways')->insert(['owner_id' => $this->oid, 'gateway_name' => 'razorpay', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()]);
            DB::table('currency_configurations')->insertOrIgnore(['owner_id' => $this->oid, 'currency' => 'INR', 'symbol' => chr(0xE2).chr(0x82).chr(0xB9), 'created_at' => now(), 'updated_at' => now()]);
            DB::table('muhurat_dates')->insertOrIgnore(['date' => now()->addMonths(2)->format('Y-m-d'), 'occasion' => 'Akshaya Tritiya', 'created_at' => now(), 'updated_at' => now()]);
            DB::table('owner_notifications')->insert(['owner_id' => $this->oid, 'title' => 'Welcome!', 'message' => 'Your demo account is ready', 'is_read' => false, 'created_at' => now(), 'updated_at' => now()]);
            DB::table('webhooks')->insert(['owner_id' => $this->oid, 'url' => 'https://example.com/webhook', 'events' => json_encode(['booking.created']), 'is_active' => true, 'created_at' => now(), 'updated_at' => now()]);
        } catch (\Exception $e) {}
    }

    private function createExtendedHRM()
    {
        try {
            $sid = DB::table('hrm_salary_types')->insertGetId(['owner_id' => $this->oid, 'name' => 'Basic', 'created_at' => now(), 'updated_at' => now()]);
            DB::table('hrm_salary_setup_header')->insert(['owner_id' => $this->oid, 'staff_id' => DB::table('staff')->where('owner_id', $this->oid)->value('id'), 'basic_salary' => 30000, 'created_at' => now(), 'updated_at' => now()]);
            DB::table('hrm_emp_attendance')->insert(['owner_id' => $this->oid, 'staff_id' => DB::table('staff')->where('owner_id', $this->oid)->value('id'), 'date' => now()->subDays(1)->format('Y-m-d'), 'status' => 'present', 'created_at' => now(), 'updated_at' => now()]);
            DB::table('hrm_employee_history')->insert(['owner_id' => $this->oid, 'staff_id' => DB::table('staff')->where('owner_id', $this->oid)->value('id'), 'action' => 'Hired', 'created_at' => now(), 'updated_at' => now()]);
            DB::table('hrm_employee_performance')->insert(['owner_id' => $this->oid, 'staff_id' => DB::table('staff')->where('owner_id', $this->oid)->value('id'), 'score' => 4.5, 'review_date' => now()->format('Y-m-d'), 'created_at' => now(), 'updated_at' => now()]);
            DB::table('hrm_leaves')->insert(['owner_id' => $this->oid, 'staff_id' => DB::table('staff')->where('owner_id', $this->oid)->value('id'), 'start_date' => now()->addDays(10)->format('Y-m-d'), 'end_date' => now()->addDays(11)->format('Y-m-d'), 'status' => 'approved', 'created_at' => now(), 'updated_at' => now()]);
            DB::table('hrm_leave_applications')->insert(['owner_id' => $this->oid, 'staff_id' => DB::table('staff')->where('owner_id', $this->oid)->value('id'), 'leave_type_id' => DB::table('hrm_leave_types')->where('owner_id', $this->oid)->value('id') ?? 1, 'reason' => 'Personal', 'created_at' => now(), 'updated_at' => now()]);
            DB::table('hrm_weekly_holidays')->insert(['owner_id' => $this->oid, 'day' => 'Sunday', 'created_at' => now(), 'updated_at' => now()]);
            DB::table('hrm_attendances')->insert(['owner_id' => $this->oid, 'staff_id' => DB::table('staff')->where('owner_id', $this->oid)->value('id'), 'date' => now()->subDays(1)->format('Y-m-d'), 'status' => 1, 'created_at' => now(), 'updated_at' => now()]);
            DB::table('hrm_payrolls')->insert(['owner_id' => $this->oid, 'staff_id' => DB::table('staff')->where('owner_id', $this->oid)->value('id'), 'month' => now()->format('Y-m'), 'amount' => 35000, 'created_at' => now(), 'updated_at' => now()]);
            DB::table('hrm_payroll_holidays')->insert(['owner_id' => $this->oid, 'date' => now()->format('Y-m-d'), 'created_at' => now(), 'updated_at' => now()]);
        } catch (\Exception $e) {}
    }

    private function createDutyRoster()
    {
        try {
            $sid = DB::table('staff')->where('owner_id', $this->oid)->value('id');
            $rid = DB::table('duty_rosters')->where('owner_id', $this->oid)->value('id');
            if ($sid) {
                $shid = DB::table('dr_shifts')->insertGetId(['owner_id' => $this->oid, 'name' => 'Morning', 'start_time' => '06:00', 'end_time' => '14:00', 'created_at' => now(), 'updated_at' => now()]);
                $rostId = DB::table('dr_rosters')->insertGetId(['owner_id' => $this->oid, 'shift_id' => $shid, 'staff_id' => $sid, 'date' => now()->format('Y-m-d'), 'created_at' => now(), 'updated_at' => now()]);
                DB::table('dr_assigned_rosters')->insert(['owner_id' => $this->oid, 'roster_id' => $rostId, 'staff_id' => $sid, 'created_at' => now(), 'updated_at' => now()]);
            }
        } catch (\Exception $e) {}
    }

    private function createTransport()
    {
        try {
            $did = DB::table('transport_drivers')->insertGetId(['owner_id' => $this->oid, 'name' => 'Mohan Lal', 'phone' => '+91981003333', 'license_no' => 'MH01-2020001', 'created_at' => now(), 'updated_at' => now()]);
            $vid = DB::table('transport_vehicles')->insertGetId(['owner_id' => $this->oid, 'vehicle_no' => 'MH01AB9999', 'type' => 'SUV', 'seats' => 7, 'created_at' => now(), 'updated_at' => now()]);
            DB::table('transport_bookings')->insert(['owner_id' => $this->oid, 'vehicle_id' => $vid, 'driver_id' => $did, 'guest_name' => 'Rajesh Patel', 'date' => now()->addDays(2)->format('Y-m-d'), 'status' => 1, 'created_at' => now(), 'updated_at' => now()]);
            DB::table('tf_vehicle_details')->insert(['owner_id' => $this->oid, 'vehicle_no' => 'MH01CC5555', 'charge_per_km' => 15, 'created_at' => now(), 'updated_at' => now()]);
            DB::table('tf_flight_details')->insert(['owner_id' => $this->oid, 'flight_no' => 'AI-101', 'airline' => 'Air India', 'origin' => 'Mumbai', 'destination' => 'Delhi', 'departure' => now()->addDays(5)->format('Y-m-d H:i:s'), 'created_at' => now(), 'updated_at' => now()]);
        } catch (\Exception $e) {}
    }

    private function createNotifications()
    {
        try {
            DB::table('notification_logs')->insert(['owner_id' => $this->oid, 'type' => 'email', 'subject' => 'Booking Confirmed', 'recipient' => 'demo@grandindian.com', 'created_at' => now(), 'updated_at' => now()]);
            DB::table('notification_templates')->insert(['name' => 'booking_confirmation', 'subject' => 'Booking #{booking_number} Confirmed', 'body' => 'Your booking is confirmed', 'created_at' => now(), 'updated_at' => now()]);
            DB::table('reminder_notifications')->insert(['owner_id' => $this->oid, 'title' => 'Upcoming Check-in', 'message' => 'Guest arriving tomorrow', 'created_at' => now(), 'updated_at' => now()]);
            DB::table('device_tokens')->insert(['owner_id' => $this->oid, 'token' => 'demo_fcm_token_12345', 'created_at' => now(), 'updated_at' => now()]);
            DB::table('mobile_checkin_checkout_logs')->insert(['owner_id' => $this->oid, 'booking_id' => DB::table('bookings')->where('owner_id', $this->oid)->value('id'), 'action' => 'checkin', 'created_at' => now(), 'updated_at' => now()]);
        } catch (\Exception $e) {}
    }

    private function createCronAndLogs()
    {
        try {
            DB::table('cron_jobs')->insertOrIgnore(['name' => 'Nightly Reports', 'command' => 'reports:generate', 'schedule' => '0 2 * * *', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()]);
            DB::table('cron_job_logs')->insert(['cron_job_id' => DB::table('cron_jobs')->value('id') ?? 1, 'status' => 'success', 'output' => 'Completed', 'created_at' => now(), 'updated_at' => now()]);
            DB::table('cron_schedules')->insert(['name' => 'Daily Cleanup', 'frequency' => 'daily', 'created_at' => now(), 'updated_at' => now()]);
            DB::table('update_logs')->insert(['version' => '1.0', 'description' => 'Initial setup', 'created_at' => now(), 'updated_at' => now()]);
            DB::table('upselling_opportunities')->insert(['owner_id' => $this->oid, 'guest_id' => DB::table('guests')->where('email', 'rajesh.patel@email.com')->value('id'), 'suggestion' => 'Room upgrade to Premium Suite', 'status' => 'pending', 'created_at' => now(), 'updated_at' => now()]);
        } catch (\Exception $e) {}
    }

    private function createLaundry()
    {
        try {
            $hid = $this->hids['hotel'];
            $oid = DB::table('laundry_orders')->insertGetId(['owner_id' => $this->oid, 'hotel_id' => $hid, 'guest_name' => 'Rajesh Patel', 'room_no' => '101', 'total' => 500, 'status' => 'pending', 'created_at' => now(), 'updated_at' => now()]);
            DB::table('hk_laundry_order_items')->insert(['laundry_order_id' => $oid, 'item_name' => 'Shirt', 'qty' => 2, 'price' => 50, 'total' => 100, 'created_at' => now(), 'updated_at' => now()]);
        } catch (\Exception $e) {}
    }

    private function createCleaning()
    {
        try {
            DB::table('cleaning_workflows')->insert(['owner_id' => $this->oid, 'hotel_id' => $this->hids['hotel'], 'name' => 'Standard Room Cleaning', 'steps' => json_encode(['Vacuum', 'Dust', 'Mop', 'Sanitize']), 'created_at' => now(), 'updated_at' => now()]);
        } catch (\Exception $e) {}
    }

    private function createMaintenance()
    {
        try {
            DB::table('maintenance_tickets')->insert(['owner_id' => $this->oid, 'hotel_id' => $this->hids['hotel'], 'title' => 'AC not cooling', 'room_no' => '102', 'priority' => 'high', 'status' => 'open', 'created_at' => now(), 'updated_at' => now()]);
        } catch (\Exception $e) {}
    }

    private function createChannelAndExcise()
    {
        try {
            DB::table('restaurant_order_channels')->insertOrIgnore(['owner_id' => $this->oid, 'channel' => 'zomato', 'is_enabled' => true, 'created_at' => now(), 'updated_at' => now()]);
            DB::table('excise_stock_registers')->insert(['owner_id' => $this->oid, 'item_name' => 'Whisky', 'opening_stock' => 100, 'closing_stock' => 95, 'date' => now()->format('Y-m-d'), 'created_at' => now(), 'updated_at' => now()]);
            DB::table('e_invoice_logs')->insert(['owner_id' => $this->oid, 'invoice_no' => 'INV-DEMO-001', 'status' => 'generated', 'created_at' => now(), 'updated_at' => now()]);
        } catch (\Exception $e) {}
    }

    private function createDigitalKeys()
    {
        try {
            $bookingId = DB::table('bookings')->where('owner_id', $this->oid)->value('id');
            if ($bookingId) {
                $did = DB::table('digital_keys')->insertGetId(['booking_id' => $bookingId, 'key_code' => 'DK' . rand(1000, 9999), 'is_active' => true, 'created_at' => now(), 'updated_at' => now()]);
                DB::table('digital_key_access_logs')->insert(['digital_key_id' => $did, 'action' => 'unlock', 'created_at' => now(), 'updated_at' => now()]);
                DB::table('digital_key_shares')->insert(['digital_key_id' => $did, 'shared_with' => 'Priya Singh', 'valid_until' => now()->addDays(2), 'created_at' => now(), 'updated_at' => now()]);
            }
        } catch (\Exception $e) {}
    }

    private function createDepositsAndTransactions()
    {
        try {
            $trx = 'DEMO' . date('Ymd') . rand(100, 999);
            DB::table('deposits')->insert(['owner_id' => $this->oid, 'trx' => $trx, 'amount' => 10000, 'charge' => 0, 'rate' => 1, 'final_amo' => 10000, 'status' => 1, 'created_at' => now(), 'updated_at' => now()]);
            DB::table('transactions')->insert(['owner_id' => $this->oid, 'trx' => $trx, 'amount' => 10000, 'charge' => 0, 'post_balance' => 10000, 'trx_type' => '+', 'details' => 'Demo deposit', 'created_at' => now(), 'updated_at' => now()]);
        } catch (\Exception $e) {}
    }

    private function createFeaturePurchases()
    {
        try {
            DB::table('owner_features')->insertOrIgnore(['owner_id' => $this->oid, 'feature_name' => 'extra_sms', 'is_enabled' => true, 'created_at' => now(), 'updated_at' => now()]);
            DB::table('feature_purchase_logs')->insert(['owner_id' => $this->oid, 'feature_name' => 'extra_sms', 'amount' => 500, 'created_at' => now(), 'updated_at' => now()]);
        } catch (\Exception $e) {}
    }

    private function createRecommendations()
    {
        try {
            $rid = DB::table('recommendation_models')->insertGetId(['name' => 'room_upgrade', 'created_at' => now(), 'updated_at' => now()]);
            DB::table('recommendations')->insert(['owner_id' => $this->oid, 'model_id' => $rid, 'guest_id' => DB::table('guests')->where('email', 'rajesh.patel@email.com')->value('id'), 'suggestion' => 'Upgrade to Premium Suite based on booking history', 'score' => 0.85, 'created_at' => now(), 'updated_at' => now()]);
            DB::table('recommendation_training_data')->insert(['model_id' => $rid, 'features' => json_encode(['nights' => 5, 'spend' => 25000]), 'label' => 1, 'created_at' => now(), 'updated_at' => now()]);
            DB::table('recommendation_feedback')->insert(['recommendation_id' => DB::table('recommendations')->where('owner_id', $this->oid)->value('id'), 'rating' => 4, 'created_at' => now(), 'updated_at' => now()]);
        } catch (\Exception $e) {}
    }

    private function createReportsAndAlerts()
    {
        try {
            DB::table('custom_report_templates')->insert(['owner_id' => $this->oid, 'name' => 'Monthly Revenue', 'columns' => json_encode(['month', 'revenue', 'bookings']), 'created_at' => now(), 'updated_at' => now()]);
            DB::table('custom_saved_reports')->insert(['owner_id' => $this->oid, 'name' => 'July 2026 Summary', 'template_id' => DB::table('custom_report_templates')->where('owner_id', $this->oid)->value('id') ?? 1, 'data' => json_encode(['revenue' => 500000]), 'created_at' => now(), 'updated_at' => now()]);
            DB::table('report_schedules')->insert(['owner_id' => $this->oid, 'name' => 'Weekly Report', 'frequency' => 'weekly', 'recipients' => 'demo@grandindian.com', 'created_at' => now(), 'updated_at' => now()]);
        } catch (\Exception $e) {}
    }

    private function createWhatsApp()
    {
        try {
            DB::table('wa_settings')->insertOrIgnore(['owner_id' => $this->oid, 'phone_number_id' => '123456789', 'access_token' => encrypt('demo_token'), 'created_at' => now(), 'updated_at' => now()]);
        } catch (\Exception $e) {}
    }

    private function createCurrencyRates()
    {
        try {
            DB::table('currency_exchange_rates')->insertOrIgnore(['base_currency' => 'INR', 'target_currency' => 'USD', 'rate' => 0.012, 'created_at' => now(), 'updated_at' => now()]);
            DB::table('currency_conversion_logs')->insert(['original_currency' => 'INR', 'target_currency' => 'USD', 'original_amount' => 1000, 'converted_amount' => 12, 'rate' => 0.012, 'created_at' => now(), 'updated_at' => now()]);
        } catch (\Exception $e) {}
    }

    private function createChangelogViews()
    {
        try {
            DB::table('changelog_views')->insert(['changelog_id' => DB::table('changelogs')->first()->id ?? 1, 'created_at' => now(), 'updated_at' => now()]);
        } catch (\Exception $e) {}
    }

    private function createNewsletter()
    {
        try {
            DB::table('newsletter_subscribers')->insertOrIgnore(['email' => 'subscriber1@email.com', 'created_at' => now(), 'updated_at' => now()]);
            DB::table('site_newsletter_subscribers')->insertOrIgnore(['email' => 'subscriber2@email.com', 'created_at' => now(), 'updated_at' => now()]);
            DB::table('subscribers')->insertOrIgnore(['email' => 'subscriber3@email.com', 'created_at' => now(), 'updated_at' => now()]);
        } catch (\Exception $e) {}
    }
}
