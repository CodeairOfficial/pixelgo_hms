<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Changelog;

$changelog = new Changelog();
$changelog->version = '3.3.0';
$changelog->title = 'Massive Multi-Business & Unified Billing Update';
$changelog->summary = 'Introduces Multi-business Context Switching, Modular Subscriptions, Vendor-level Payment Gateways, Global Attributes, and Unified Master Billing.';
$changelog->content = '<p>We are thrilled to announce v3.3.0 which transforms the system into a complete Multi-Business Enterprise Suite.</p>';
$changelog->features_added = json_encode([
    'Modular Subscription Architecture allowing vendors to purchase and manage Hotel, Restaurant, Bar, Banquet, and Resort add-ons.',
    'Vendor-level Payment Gateway configuration (PayU, Cashfree, PhonePe, Paytm, CCAvenue, GoKwik, UPI, Bank Transfer).',
    'Smart Guest Checkout with dynamic Vendor API Key selection and Deep Linking UPI Intents.',
    'Unified Master Billing Engine ("Charge to Room") integrating Bar POS, Banquet, and Resort charges directly to the Hotel Guest Checkout Invoice.',
    'Global Attributes (Amenities, Facilities, Bed Types) mapped to specific business modes.',
    'Flutter App Parity with full Multi-Business Context Isolation and Dynamic UI.'
]);
$changelog->features_improved = json_encode([
    'Decoupled Legacy Plans from SaaS vendor assignment interface.',
    'Admin Subscriber List now supports manual subscription assignment and real-time vendor notification.',
    'Revamped Admin Vendor Details page with comprehensive cross-module Business Analytics.',
    'Main landing page completely readdressed to reflect All-in-One Enterprise Suite.',
    'Dynamic Schema.org JSON-LD SEO implementation.'
]);
$changelog->features_fixed = json_encode([
    'Fixed registration page Location Auto-Fetch bug by implementing IP-based fallback when GPS is unavailable.',
    'Fixed Resort assignment validation error for Vendor profile updates.'
]);
$changelog->technical_details = 'Database migrated non-destructively for modes (JSON arrays). Flutter App updated to support url_launcher and image_picker.';
$changelog->impact_details = 'Vendors can now run their entire enterprise under a single unified dashboard and generate a single invoice for guests.';
$changelog->type = 'major';
$changelog->status = 'published';
$changelog->show_popup = 1;
$changelog->is_critical = 1;
$changelog->release_date = now();
$changelog->created_by = 1; // Assuming Admin ID 1
$changelog->save();

echo "Changelog for v3.3.0 created successfully.\n";
