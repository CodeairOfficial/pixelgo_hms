<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::table('changelogs')->insert([
            'version' => '2.6.9',
            'title' => 'Domain Management & UI Enhancements',
            'summary' => 'Introduced scalable domain management system, UI improvements, and core system optimizations.',
            'content' => '<p>This update brings a major overhaul to the domain management system, allowing vendors to manage multiple hotels with ease. It also includes significant UI improvements and system stability fixes.</p>',
            'features_added' => json_encode([
                'Epic: Vendor-Specific Custom Website & Guest Portal for Each Hotel (Multi-site Architecture)',
                'Subdomain and Custom Domain Infrastructure (DNS, SSL, Vendor Routing Middleware)',
                'Vendor Website Theming & Branding (Logo, Color, Font, Nav/Footer Customization)',
                'CMS Page Builder: Homepage, Gallery, Features, FAQ, Special Blocks for Vendor Sites',
                'Vendor CMS: Content, Pages, Testimonials, Features, FAQ, and Gallery Management',
                'Booking Engine Integration for Vendor Websites (Per-Hotel Search, Book, Multi-Flow)',
                'Vendor Guest Portal: Dashboard, Booking Management, Loyalty, Preferences, Reviews & Wishlist',
                'Guest Account Model & Authentication: Login, Register, Profile, Password Reset, Guest Portal',
                'Testimonials, Reviews, and Moderation for Vendor Websites',
                'Analytics, Widgets & 3rd Party Integrations (GA, Facebook, Chat) Per Vendor Site',
                'SEO, Sitemap, OG/Meta Tag and Robots.txt Automation for Vendor Sites',
                'Newsletter and Blog System (Optional, Advanced) for Vendors',
                'Database Schema Extension for Vendor Websites, Pages, Features, Testimonials, and Guest Accounts',
                'Added POS button to Vendor Header for quick access',
                'Scalable Domain Management System for multi-hotel vendors',
                'Vendor Subdomain Support (Instant Activation)',
                'Standalone Domain Support with Cloudflare SSL',
                'Dynamic Domain Configuration UI',
                'Zero-Touch SSL Management'
            ]),
            'features_fixed' => json_encode([
                'Fixed Primary Domain input width in settings',
                'Fixed Vendor Header button styling (Hotel Selection, Day Shift)',
                'Fixed awkward button placement in Domain Settings'
            ]),
            'features_improved' => json_encode([
                'Refactored Domain Management UI',
                'Improved System Versioning display',
                'Enhanced Form Validation for Domains',
                'Roadmap Phase 1: Foundation & Setup',
                'Roadmap Phase 2: Vendor Profile Management',
                'Roadmap Phase 3: Catalog & Inventory Management',
                'Roadmap Phase 4: Booking & Reservation System',
                'Roadmap Phase 5: Analytics & Reporting',
                'Roadmap Phase 6: Communication & Messaging',
                'Roadmap Phase 7: Payments & Commission',
                'Roadmap Phase 8: Advanced Features & Optimization',
                'Roadmap Phase 9: Testing & Quality Assurance',
                'Roadmap Phase 10: Deployment & Documentation'
            ]),
            'technical_details' => json_encode([
                'Updated database schema for domains',
                'Optimized helper functions',
                'Refactored DomainController logic'
            ]),
            'impact_details' => json_encode([
                'Vendors can now manage domains more efficiently',
                'Improved user experience with cleaner UI'
            ]),
            'type' => 'major',
            'status' => 'published',
            'show_popup' => 1,
            'is_critical' => 0,
            'release_date' => Carbon::now(),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('changelogs')->where('version', '2.6.9')->delete();
    }
};
