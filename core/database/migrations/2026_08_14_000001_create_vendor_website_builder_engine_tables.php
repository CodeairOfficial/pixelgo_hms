<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Vendor Website Settings (Header, Logo, Utility Bar, Footer & SMTP)
        if (!Schema::hasTable('vendor_website_settings')) {
            Schema::create('vendor_website_settings', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('owner_id');
                $table->unsignedBigInteger('outlet_id')->nullable();
                $table->string('business_model')->default('hotel'); // hotel, resort, restaurant, bar, banquet
                
                // Header & Utility Bar
                $table->boolean('utility_bar_enabled')->default(true);
                $table->string('utility_phone')->nullable();
                $table->string('utility_address')->nullable();
                $table->string('announcement_text')->nullable();
                $table->string('currency_code')->default('INR'); // INR, USD, EUR, GBP
                
                // Logo Branding & Height Scaler
                $table->string('logo_light')->nullable();
                $table->string('logo_dark')->nullable();
                $table->integer('logo_height')->default(54); // 40px - 100px
                $table->string('menu_style')->default('burger_offcanvas'); // burger_offcanvas, inline
                $table->json('social_links')->nullable(); // instagram, facebook, twitter, youtube, linkedin
                
                // Footer & Mandatory Platform Attribution
                $table->text('footer_description')->nullable();
                $table->string('mandatory_credit')->default('Designed & Engineered by PixelGo HMS OS');
                $table->string('mandatory_credit_url')->default('https://pixelgo.live');
                
                // Hotel Custom Stay Instructions (for Confirmation Email)
                $table->json('hotel_stay_instructions')->nullable();
                
                // Privilege Club Newsletter & Custom Vendor SMTP Setup
                $table->string('mail_driver')->default('platform_default'); // platform_default, custom_smtp, gmail_oauth
                $table->string('smtp_host')->nullable();
                $table->integer('smtp_port')->default(587);
                $table->string('smtp_username')->nullable();
                $table->text('smtp_password')->nullable();
                $table->string('smtp_encryption')->default('tls');
                $table->string('from_address')->nullable();
                $table->string('from_name')->nullable();
                
                $table->timestamps();
                
                $table->foreign('owner_id')->references('id')->on('owners')->onDelete('cascade');
            });
        }

        // 2. Zero-Hardcode Page Sections Customizer
        if (!Schema::hasTable('vendor_website_sections')) {
            Schema::create('vendor_website_sections', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('owner_id');
                $table->unsignedBigInteger('outlet_id')->nullable();
                $table->string('page_key')->default('home'); // home, rooms, offers, contact, etc.
                $table->string('section_key'); // hero, offers, legacy, rooms, experiences, outlets, stories, reviews
                $table->string('badge_text')->nullable();
                $table->string('title')->nullable();
                $table->text('subtitle')->nullable();
                $table->longText('body_content')->nullable();
                $table->string('primary_image')->nullable();
                $table->string('secondary_image')->nullable();
                $table->json('extra_data')->nullable(); // Rules, metric counters, positions
                $table->boolean('is_active')->default(true);
                $table->integer('sort_order')->default(0);
                $table->timestamps();
                
                $table->foreign('owner_id')->references('id')->on('owners')->onDelete('cascade');
            });
        }

        // 3. Multilevel Menu Builder with FontAwesome Icons
        if (!Schema::hasTable('vendor_website_menus')) {
            Schema::create('vendor_website_menus', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('owner_id');
                $table->unsignedBigInteger('outlet_id')->nullable();
                $table->unsignedBigInteger('parent_id')->nullable(); // Null for top-level, ID for submenus
                $table->string('menu_location')->default('header_offcanvas'); // header_offcanvas, footer_col1, footer_col2
                $table->string('title');
                $table->string('link_type')->default('spa_view'); // spa_view, route_name, external_url
                $table->string('target_value'); // 'rooms-list', '#suites', 'http...'
                $table->string('icon_class')->nullable(); // e.g. 'fa-solid fa-hotel', 'fa-utensils'
                $table->integer('sort_order')->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
                
                $table->foreign('owner_id')->references('id')->on('owners')->onDelete('cascade');
                $table->foreign('parent_id')->references('id')->on('vendor_website_menus')->onDelete('cascade');
            });
        }

        // 4. Guest FRRO Form C International Compliance
        if (!Schema::hasTable('guest_frro_compliances')) {
            Schema::create('guest_frro_compliances', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('booking_id');
                $table->unsignedBigInteger('outlet_id')->nullable();
                $table->string('nationality_type')->default('DOMESTIC'); // DOMESTIC, INTERNATIONAL
                $table->string('full_name');
                $table->string('mobile_phone');
                $table->string('email_address');
                
                // Domestic Identification
                $table->string('domestic_id_type')->nullable(); // AADHAAR, VOTER_ID, DRIVING_LICENSE
                $table->string('domestic_id_number')->nullable();
                
                // International Foreign Guest FRRO Form C Mandatory Fields
                $table->string('passport_number')->nullable();
                $table->date('passport_expiry_date')->nullable();
                $table->string('country_of_citizenship')->nullable();
                $table->string('visa_number')->nullable();
                $table->string('visa_type')->nullable(); // TOURIST, BUSINESS, E-VISA
                $table->date('visa_expiry_date')->nullable();
                $table->string('port_of_entry_in_india')->nullable();
                $table->date('date_of_arrival_in_india')->nullable();
                $table->text('address_in_home_country')->nullable();
                
                $table->string('status')->default('PENDING'); // PENDING, GENERATED, SUBMITTED_TO_MHA
                $table->timestamps();
                
                $table->foreign('booking_id')->references('id')->on('bookings')->onDelete('cascade');
            });
        }

        // 5. Privilege Club Outlet-Isolated Newsletter Subscribers
        if (!Schema::hasTable('newsletter_subscribers')) {
            Schema::create('newsletter_subscribers', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('owner_id');
                $table->unsignedBigInteger('outlet_id')->nullable();
                $table->string('business_model')->default('hotel'); // hotel, resort, restaurant, bar, banquet
                $table->string('email');
                $table->string('subscription_source')->default('footer_widget');
                $table->string('status')->default('subscribed');
                $table->timestamp('subscribed_at')->useCurrent();
                $table->timestamps();
                
                $table->foreign('owner_id')->references('id')->on('owners')->onDelete('cascade');
            });
        } else {
            // The first create (2025_01_26_000011) already built the table
            // with a different schema, but the NewsletterSubscriber model
            // uses this one. Add only the missing columns.
            Schema::table('newsletter_subscribers', function (Blueprint $table) {
                if (!Schema::hasColumn('newsletter_subscribers', 'outlet_id')) {
                    $table->unsignedBigInteger('outlet_id')->nullable()->after('owner_id');
                }
                if (!Schema::hasColumn('newsletter_subscribers', 'business_model')) {
                    $table->string('business_model')->default('hotel')->after('outlet_id');
                }
                if (!Schema::hasColumn('newsletter_subscribers', 'subscription_source')) {
                    $table->string('subscription_source')->default('footer_widget')->after('email');
                }
                if (!Schema::hasColumn('newsletter_subscribers', 'status')) {
                    $table->string('status')->default('subscribed')->after('subscription_source');
                }
                if (!Schema::hasColumn('newsletter_subscribers', 'subscribed_at')) {
                    $table->timestamp('subscribed_at')->nullable()->after('status');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('newsletter_subscribers');
        Schema::dropIfExists('guest_frro_compliances');
        Schema::dropIfExists('vendor_website_menus');
        Schema::dropIfExists('vendor_website_sections');
        Schema::dropIfExists('vendor_website_settings');
    }
};
