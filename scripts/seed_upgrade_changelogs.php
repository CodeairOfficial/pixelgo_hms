<?php

use App\Models\Changelog;

// 1. Seed v4.4.0
$v44 = Changelog::firstOrNew(['version' => '4.4.0']);
$v44->title = 'Enterprise Release v4.4.0 - Multi-Outlet Unified Group & POS/BOM Architecture';
$v44->summary = 'Enterprise unified combined billing engine for 5-outlet hospitality groups, POS recipe BOM deductions, bar liquid dispensing logs, and ground staff PWA translations across 11 Indian languages.';
$v44->content = implode("\n", [
    'Enterprise Release v4.4.0 - Multi-Outlet Unified Group & POS/BOM Architecture',
    'Release Date: 2026-08-02',
    '',
    'Added',
    '- MasterGroupInvoiceController: 5-outlet combined unified tax invoices for Hotel, Restaurant, Bar, Banquet, and Resort.',
    '- Recipe Bill of Materials (BOM): Automatic inventory raw ingredient deductions upon restaurant order preparation.',
    '- Bar Liquid Volume Tracking: Accurate milliliter (mL) dispensing logs and automated excise daily registers.',
    '- Banquet Booking Buffers: Session buffer time controls to prevent booking collisions.',
    '- Ground Staff Offline PWA: Dynamic service worker sync and 11 regional Indian language translations.',
    '',
    'Improved',
    '- Composite performance database indexes across high-traffic order and booking queries.',
    '- Thermal receipt printer formatting for standard 80mm POS hardware.'
]);
$v44->features_added = json_encode([
    'MasterGroupInvoiceController for 5-outlet unified combined billing',
    'Recipe Bill of Materials (BOM) deduction on kitchen orders',
    'Bar mL liquid volume tracking and excise registers',
    'Banquet booking session buffer collision prevention',
    'Ground staff offline PWA and 11-language Google Translate widget'
]);
$v44->features_fixed = json_encode([
    'Fixed owner_id scoping across outlet transactions',
    'Resolved notification hover color contrast in admin topbar'
]);
$v44->features_improved = json_encode([
    'Composite database indexing for enterprise throughput',
    'Enhanced thermal receipt layouts for 80mm printers'
]);
$v44->technical_details = json_encode([
    'Added restaurant_item_recipes table',
    'Added passes, coupons, and vip_bottle_lockers tables',
    'Added dpdp_consent_logs and erasure requests'
]);
$v44->impact_details = json_encode([
    'Unified group billing allows single checkout invoice for multi-outlet resorts',
    'Automated raw ingredient deduction eliminates manual inventory audits'
]);
$v44->type = 'major';
$v44->status = 'published';
$v44->show_popup = false;
$v44->is_critical = false;
$v44->release_date = '2026-08-02';
$v44->save();
echo "Changelog v4.4.0 saved with ID: " . $v44->id . "\n";

// 2. Seed v4.5.0
$v45 = Changelog::firstOrNew(['version' => '4.5.0']);
$v45->title = 'Enterprise Release v4.5.0 - Website Builder CMS Engine & Luxury Showcase Suite';
$v45->summary = 'Dedicated isolated CMS navigation across Hotel, Restaurant, Bar, Banquet, and Resort properties, dynamic Sliders, FAQs, Brands, Testimonials, and Features wiring, and 180-frame liquid hero canvas showcase engine.';
$v45->content = implode("\n", [
    'Enterprise Release v4.5.0 - Website Builder CMS Engine & Luxury Showcase Suite',
    'Release Date: 2026-08-14',
    '',
    'Added',
    '- Isolated CMS Sidebars: Dedicated navigation panels for Hotel, Restaurant, Bar, Banquet, and Resort website CMS.',
    '- Dynamic Vendor Website Builder: Direct integration of Sliders, FAQs, Brands, Testimonials, and Features into live vendor domains.',
    '- Interactive Showcases: Live showcase viewers for Hotel CMS Booking and Vendor CMS Master Group.',
    '- Liquid Hero Preloader: 180-frame high-performance canvas preloader sequence on public landing portal.',
    '- Bulletproof Property Switching: Failsafe switchHotel route and root owner context resolution.',
    '',
    'Improved',
    '- Streamlined sidebar titles for ergonomic vendor management.',
    '- Zero 500 error route verification across all website settings and outlet views.'
]);
$v45->features_added = json_encode([
    'Multi-Module Isolated CMS navigation for Hotel, Restaurant, Bar, Banquet, and Resort',
    'Dynamic Slider, FAQ, Brand, Testimonial, and Feature wiring into vendor sites',
    'Interactive Multi-Outlet Showcase Viewers for Hotel CMS & Vendor Master',
    'Preloaded 180-frame liquid hero animation sequence on landing portal',
    'Failsafe property switching and topnav context resolution'
]);
$v45->features_fixed = json_encode([
    'Resolved invalid Blade route calls in website settings and outlets views',
    'Failsafe switchHotel route in OwnerController for bulletproof property switching'
]);
$v45->features_improved = json_encode([
    'Shortened sidebar and CMS navigation titles for optimal ergonomics',
    'Smooth 55s brand marquee animation with auto-invert dark background filter'
]);
$v45->technical_details = json_encode([
    'Added vendor_website_settings, vendor_website_sections, and vendor_website_menus tables',
    'Synchronized routes and isolated blade sidebar partials'
]);
$v45->impact_details = json_encode([
    'Vendors can now design and launch independent websites for each property outlet',
    'Seamless tenant context switching without session loss'
]);
$v45->type = 'major';
$v45->status = 'published';
$v45->show_popup = true;
$v45->is_critical = true;
$v45->release_date = '2026-08-14';
$v45->save();
echo "Changelog v4.5.0 saved with ID: " . $v45->id . "\n";
