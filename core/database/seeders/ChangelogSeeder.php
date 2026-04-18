<?php

namespace Database\Seeders;

use App\Models\Changelog;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class ChangelogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        \DB::table('changelog_views')->truncate();
        \DB::table('changelogs')->truncate();

        $path = 'c:\\xampp\\htdocs\\hotel\\changelogs.md';
        if (!file_exists($path)) {
            return;
        }

        $text = file_get_contents($path);

        $blocks = [];

        $headers = [];
        if (preg_match_all('/^\[\s*(\d+\.\d+\.\d+)\s*\]\s*-\s*([^\n]+)$/mi', $text, $m, PREG_OFFSET_CAPTURE)) {
            for ($i = 0; $i < count($m[0]); $i++) {
                $headers[] = ['ver' => $m[1][$i][0], 'start' => $m[0][$i][1], 'date' => $m[2][$i][0]];
            }
        }
        if (preg_match_all('/^Stable\s+v(\d+\.\d+(?:\.\d+)?)\b.*$/mi', $text, $m, PREG_OFFSET_CAPTURE)) {
            for ($i = 0; $i < count($m[0]); $i++) {
                $headers[] = ['ver' => $m[1][$i][0], 'start' => $m[0][$i][1], 'date' => null];
            }
        }
        if (preg_match_all('/^System\s+Update\s+v(\d+\.\d+\.\d+)\b.*$/mi', $text, $m, PREG_OFFSET_CAPTURE)) {
            for ($i = 0; $i < count($m[0]); $i++) {
                $headers[] = ['ver' => $m[1][$i][0], 'start' => $m[0][$i][1], 'date' => null];
            }
        }

        usort($headers, function ($a, $b) { return $a['start'] <=> $b['start']; });
        for ($i = 0; $i < count($headers); $i++) {
            $ver = $headers[$i]['ver'];
            if (strlen($ver) === 4 && substr_count($ver, '.') === 1) { $ver = $ver . '.0'; }
            $start = $headers[$i]['start'];
            $end = ($i + 1 < count($headers)) ? $headers[$i + 1]['start'] : strlen($text);
            $content = trim(substr($text, $start, $end - $start));
            $blocks[$ver] = $content;
        }

        if (!isset($blocks['2.6.5'])) {
            $blocks['2.6.5'] = implode("\n", [
                'System Update v2.6.5 – Restaurant & Vendor Enhancements',
                'Release Date: ' . Carbon::now()->format('Y-m-d'),
                '',
                'Added',
                '- Restaurant Areas management',
                '- Restaurant Tables management',
                '- Restaurant Categories',
                '- Restaurant Groups',
                '- Restaurant Items',
                '- Restaurant Item Variants',
                '- Inventory Items and Movements',
                '- Waste Log tracking',
                '- Damage tracking',
                '- Return tracking',
                '- POS order printing',
                '- Vendor custom domain support finalized',
                '',
                'Fixed',
                '- Null room_number access in POS booking list',
                '- Vendor changelog links pointing to admin routes',
                '',
                'Improved',
                '- Numeric-aware table ordering in POS',
                '- Booking dropdown sorted by room number',
                '- Permissions auto-generation for new restaurant routes',
                '- Changelog vendor show navigation (previous/next)',
                '',
                'Technical Details',
                '- Owner ID columns added to restaurant tables',
                '- Permissions updated via route scan command',
                '- Auto-increment integrity fixes for permissions table',
                '- Cache refresh recommended after update',
                '',
                'Business Impact',
                '- Complete restaurant operations for vendors',
                '- Accurate role-based access for staff',
                '- Improved POS stability'
            ]);
        }

        if (!isset($blocks['2.7.0'])) {
            $blocks['2.7.0'] = implode("\n", [
                'System Update v2.7.0 – Guest Dashboard & Multi-Hotel Enhancements',
                'Release Date: 2025-01-01',
                '',
                'Added',
                '- Guest Dashboard (Profile, Bookings, KYC, Payments, Companions)',
                '- Login as Guest in Admin Panel',
                '- Multi-Hotel Support (Plan features)',
                '- Vendor Theme Selection',
                '',
                'Fixed',
                '- Template class not found error in Vendor Settings',
                '- Admin Plan UI improvements',
                '',
                'Improved',
                '- Guest Check-in/Check-out workflow',
                '- Vendor dashboard consistency',
                '',
                'Technical Details',
                '- New Guest Companion table',
                '- Admin Login-as-Guest implementation',
                '',
                'Business Impact',
                '- Enhanced guest experience',
                '- Better admin control over guest accounts'
            ]);
        }

        if (!isset($blocks['2.7.1'])) {
            $blocks['2.7.1'] = implode("\n", [
                'System Update v2.7.1 – Booking Stability & Test Tools',
                'Release Date: ' . Carbon::now()->format('Y-m-d'),
                '',
                'Added',
                '- Internal test route for validating daily, hourly & monthly bookings',
                '- Debug utilities for fixing guests and booking_action_histories auto-increments',
                '',
                'Fixed',
                '- Attempt to read property \"username\" on null in owner booking listing',
                '',
                'Improved',
                '- Booking error diagnostics and maintenance tooling',
                '',
                'Technical Details',
                '- New /test-bookings/run route (local only) for automated booking flow checks',
                '- Additional debug routes for guests and booking_action_histories schema corrections',
                '',
                'Business Impact',
                '- More reliable booking flows across daily, hourly and monthly stays',
                '- Faster debugging for production booking data issues'
            ]);
        }

        if (!isset($blocks['3.0.0'])) {
            $blocks['3.0.0'] = implode("\n", [
                'System Update v3.0.0 - Banquet, Bar & Unified HMS Launch',
                'Release Date: ' . Carbon::now()->format('Y-m-d'),
                '',
                'Added',
                '- Complete Banquet & Lawn Booking Module (Venues, Packages, BEO Workflow)',
                '- Complete Bar Operations Module (Liquor Inventory, POS Orders, Deductions)',
                '- Vendor Onboarding & Business Mode Selection (Hotel, Restaurant, Bar, Banquet)',
                '- Document Upload & KYC for Vendors (GST, FSSAI, Liquor License)',
                '- Master Guest Ledger (Merge Room, Restaurant, and Bar bills into one folio)',
                '- Thermal Receipt Printing (ESC/POS compatible 80mm bills for F&B)',
                '- A4 BEO Invoice Generation for Banquets',
                '- Flutter Mobile App: Forgot Password Flow & Profile Settings',
                '',
                'Fixed',
                '- Global Timezone issue (now dynamic per vendor hotel settings instead of hardcoded)',
                '- Missing Flutter API integrations (fully replaced placeholder screens)',
                '- App state return type errors and linter warnings in Flutter build',
                '',
                'Improved',
                '- Unified Dashboard dynamically adjusts widgets based on active Business Modes',
                '- Dynamic Sidebar navigation tailored to vendor subscriptions',
                '- Standardized all API responses to responseSuccess/responseError macros',
                '',
                'Technical Details',
                '- New migrations for Event Venues, Packages, Bookings, Bar Items, Orders',
                '- Multi-tenant isolation (CurrentOwner trait) strictly enforced across new modules',
                '- Real-time time-conflict detection for Event Venues using whereBetween',
                '- Upgraded Flutter app to use SharedPreferences for real settings persistence',
                '',
                'Business Impact',
                '- India\'s first unified HMS + Banquet + POS SaaS ready for production',
                '- Vendor customizability significantly increased via Onboarding flows',
                '- Faster F&B checkout via thermal printing and Master Bill integration'
            ]);
        }

        if (!isset($blocks['3.1.0'])) {
            $blocks['3.1.0'] = implode("\n", [
                'System Update v3.1.0 - Complete Flutter API Parity & Bar POS Enhancements',
                'Release Date: ' . Carbon::now()->format('Y-m-d'),
                '',
                'Added',
                '- Complete 1:1 Parity between Web Owner Controllers and API Owner Controllers (66+ Controllers synced)',
                '- Bar POS Table Selection and Occupancy Tracking',
                '- Comprehensive Bar Item Categorization (Drinks, Snacks, Ice Cubes, Cigarettes)',
                '- Unified Header POS Dropdown in Owner Dashboard (Restaurant vs Bar)',
                '- Dedicated "Vendors/Owners" Menu Group in Super Admin Panel',
                '',
                'Fixed',
                '- Missing routes and view integrity errors across the backend',
                '- Flawed API notifications handling mapped directly to JSON responseErrors',
                '',
                'Improved',
                '- Vendor UX simplified and better structured in Admin sidebar'
            ]);
        }

        foreach ($blocks as $ver => $content) {
            $title = null;
            $type = 'minor';
            $date = Carbon::now();
            if (preg_match('/^\[\s*'.preg_quote($ver,'/').'\s*\]\s*-\s*(\d{4}-\d{2}-\d{2})/m', $content, $dm)) {
                $date = Carbon::parse($dm[1]);
            } elseif (preg_match('/Release\s*Date\s*:\s*(.+)/i', $content, $dm)) {
                $date = Carbon::parse(trim($dm[1]));
            }

            if (preg_match('/Title\s*:\s*"([^"]+)"/i', $content, $tm)) {
                $title = $tm[1];
            } elseif (preg_match('/^Stable\s+v'.preg_quote($ver,'/').'\s*(.+)$/m', $content, $tm)) {
                $title = trim($tm[1]);
            } else {
                $title = 'System Update v'.$ver;
            }

            if (preg_match('/\bhotfix\b/i', $content)) { $type = 'hotfix'; }
            elseif (preg_match('/\bpatch\b/i', $content)) { $type = 'patch'; }
            elseif (preg_match('/\bmajor\b/i', $content)) { $type = 'major'; }
            elseif (preg_match('/\bminor\b/i', $content)) { $type = 'minor'; }

            $lines = preg_split('/\r?\n/', $content);
            $current = null;
            $added = [];
            $fixed = [];
            $improved = [];
            $technical = [];
            $impact = [];

            foreach ($lines as $line) {
                $l = trim($line);
                if ($l === '') { continue; }
                if (preg_match('/^(Added|New Features|New Features Added)\b/i', $l)) { $current = 'added'; continue; }
                if (preg_match('/^(Fixed|Bug Fixes|Bug Fixes \& Improvements|Critical Fixes)\b/i', $l)) { $current = 'fixed'; continue; }
                if (preg_match('/^(Improved|Performance Improvements|Enhanced Features)\b/i', $l)) { $current = 'improved'; continue; }
                if (preg_match('/^(Technical|Technical Details|Technical Improvements|Configuration \& Settings|Migration \& Upgrade|Security \& Performance|Testing \& Quality Assurance)\b/i', $l)) { $current = 'technical'; continue; }
                if (preg_match('/^(Impact|Business Impact)\b/i', $l)) { $current = 'impact'; continue; }
                if (preg_match('/^[-\*]\s*(.+)$/', $l, $mm)) {
                    $val = trim($mm[1]);
                    if ($current === 'added') { $added[] = $val; }
                    elseif ($current === 'fixed') { $fixed[] = $val; }
                    elseif ($current === 'improved') { $improved[] = $val; }
                    elseif ($current === 'technical') { $technical[] = $val; }
                    elseif ($current === 'impact') { $impact[] = $val; }
                } elseif (preg_match('/^\d+\.\s*(.+)$/', $l, $mm)) {
                    $val = trim($mm[1]);
                    if ($current === 'added') { $added[] = $val; }
                    elseif ($current === 'fixed') { $fixed[] = $val; }
                    elseif ($current === 'improved') { $improved[] = $val; }
                    elseif ($current === 'technical') { $technical[] = $val; }
                    elseif ($current === 'impact') { $impact[] = $val; }
                }
            }

            Changelog::create([
                'version' => $ver,
                'title' => $title,
                'summary' => null,
                'content' => $content,
                'features_added' => $added,
                'features_fixed' => $fixed,
                'features_improved' => $improved,
                'technical_details' => $technical,
                'impact_details' => $impact,
                'type' => $type,
                'status' => 'published',
                'show_popup' => true,
                'is_critical' => false,
                'release_date' => $date,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]);
        }

        if (!Changelog::where('version', '2.6.5')->exists()) {
            Changelog::create([
                'version' => '2.6.5',
                'title' => 'System Update v2.6.5 – Restaurant & Vendor Enhancements',
                'summary' => 'Restaurant module completed, vendor custom domains, permissions auto-update, and stability fixes.',
                'content' => 'Full details included below in structured sections.',
                'features_added' => [
                    'Restaurant Areas management',
                    'Restaurant Tables management',
                    'Restaurant Categories',
                    'Restaurant Groups',
                    'Restaurant Items',
                    'Restaurant Item Variants',
                    'Inventory Items and Movements',
                    'Waste Log tracking',
                    'Damage tracking',
                    'Return tracking',
                    'POS order printing',
                    'Vendor custom domain support finalized'
                ],
                'features_fixed' => [
                    'Null room_number access in POS booking list',
                    'Vendor changelog links pointing to admin routes'
                ],
                'features_improved' => [
                    'Numeric-aware table ordering in POS',
                    'Booking dropdown sorted by room number',
                    'Permissions auto-generation for new restaurant routes',
                    'Changelog vendor show navigation (previous/next)'
                ],
                'technical_details' => [
                    'Owner ID columns added to restaurant tables',
                    'Permissions updated via route scan command',
                    'Auto-increment integrity fixes for permissions table',
                    'Cache refresh recommended after update'
                ],
                'impact_details' => [
                    'Complete restaurant operations for vendors',
                    'Accurate role-based access for staff',
                    'Improved POS stability'
                ],
                'type' => 'minor',
                'status' => 'published',
                'show_popup' => true,
                'is_critical' => false,
                'release_date' => Carbon::now(),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]);
        }

        if (!Changelog::where('version', '3.2.0')->exists()) {
            Changelog::create([
                'version' => '3.2.0',
                'title' => 'System Update v3.2.0 - Comprehensive Reports & GST Compliance',
                'summary' => 'Introduced new comprehensive reports for all modules including Bar, Banquet, and GST. Upgraded UI with export features and mobile responsiveness.',
                'content' => 'Full details included below in structured sections.',
                'features_added' => [
                    'Comprehensive GST Reports (GSTR-1, GSTR-3B, GSTR-9, CMP-08, GSTR-4) for regular and composition schemes',
                    'SaaS Admin GST Compliance Reports (GSTR-9C, GSTR-8, GSTR-7, GSTR-5A)',
                    'New dedicated Bar Operations Reports (Daily Sales, Top Items, Inventory Consumption)',
                    'New dedicated Banquet Halls & Lawns Reports (Bookings, Revenue)',
                    'Export options (Print, PDF, Excel, CSV, Email) added to all report views',
                    'Nested Report groupings in Vendor sidebar and Flutter Owner Dashboard'
                ],
                'features_fixed' => [
                    'Duplicate page titles on all report views resolved',
                    '500 Internal Server Error on quick banquet booking page resolved',
                    'Flutter compilation and legacy Firebase local notification errors fixed'
                ],
                'features_improved' => [
                    'Upgraded all FCM notifications to use the modern HTTP v1 API',
                    'Role-based staff notification synchronization across all 4 businesses',
                    'Mobile responsiveness on all report pages including export button groups',
                    'SEO engine capabilities expanded with JSON-LD schema integration'
                ],
                'technical_details' => [
                    'Integrated google/apiclient for dynamic FCM v1 OAuth2 tokens',
                    'Removed all testing files/directories to clean up production build',
                    'Added nested ExpansionTile routing capabilities to Flutter Owner app'
                ],
                'impact_details' => [
                    'Fully GST compliant reporting architecture for both vendors and platform admins',
                    'Unified analytics and export capabilities across all business modules',
                    'Reliable and future-proof push notification delivery'
                ],
                'type' => 'major',
                'status' => 'published',
                'show_popup' => true,
                'is_critical' => false,
                'release_date' => Carbon::now(),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]);
        }

        if (!Changelog::where('version', '3.4.0')->exists()) {
            Changelog::create([
                'version' => '3.4.0',
                'title' => 'System Update v3.4.0 - Universal Razorpay Routing & Banquet Quotations',
                'summary' => 'Transformed all vendor sub-systems (Restaurant, Bar, Resort, Banquet) into unified Razorpay Route engines enabling automated platform commission splits. Added Quotation links and Real-Time Occupancy APIs for Banquets.',
                'content' => 'Full details included below in structured sections.',
                'features_added' => [
                    'Super Admin Global Commission configuration mapping (Fixed/Percentage)',
                    'Vendor KYC Onboarding interface for Razorpay Linked Account generation',
                    'Razorpay Route Integrations injected directly into Restaurant and Bar POS operations',
                    'Banquet Event Order (BEO) Quotation Generator with public shareable URLs and PDF export',
                    'Public Banquet Checkout portal allowing clients to securely pay invoices online',
                    'Dedicated Real-Time Availability Engine for Banquet blocking overlapping bookings',
                    'Razorpay Transfers Master Ledger tracking exact vendor net payouts and platform fees'
                ],
                'features_fixed' => [
                    'Bar POS and Restaurant POS bypassing online verification gates safely patched',
                    'Resort Booking API instantly approving without transaction settlement fixed'
                ],
                'features_improved' => [
                    'Unified the payment ecosystem so all 5 vendor businesses strictly obey the Super Admin wallet routes',
                    'Hard mathematical collision prevention applied to the Guest API for Banquet reservations'
                ],
                'technical_details' => [
                    'Razorpay\Api\Api class injected deep into BarOrderController and PosController',
                    'EventPaymentController created to handle unique public quotation BEO parsing and signature matching'
                ],
                'impact_details' => [
                    'Super Admin now automatically harvests exact commissions flawlessly without manual reconciliation',
                    'Instant digital booking confirmation for Banquets eliminating walk-in dependency'
                ],
                'type' => 'major',
                'status' => 'published',
                'show_popup' => true,
                'is_critical' => false,
                'release_date' => Carbon::now(),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]);
        }
    }
}
