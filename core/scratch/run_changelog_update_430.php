<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Changelog;

$existing = Changelog::where('version', '4.3.0')->first();
if ($existing) {
    echo "Changelog 4.3.0 already exists with ID: " . $existing->id . "\n";
} else {
    $c = new Changelog();
    $c->version = '4.3.0';
    $c->title = 'Enterprise Release v4.3.0 - India Payment, GST compliance, WhatsApp notify, PWA & Channel manager Suite';
    $c->summary = 'A landmark update integrating UPI direct payments, multi-tier India GST split calculation engine, multi-gateway WhatsApp messaging triggers, responsive mobile PWA for ground staff, and Channex developer channel manager integration.';
    $c->content = implode("\n", [
        'Enterprise Release v4.3.0 - India Payment, GST compliance, WhatsApp notify, PWA & Channel manager Suite',
        'Release Date: 2026-07-13',
        '',
        'Added',
        '- Direct UPI Payments Gateway (Step 1): Enabled direct UPI QR generation, dynamic UPI intent links, and transaction logs across all vendor checkout models.',
        '- Tiered GST calculation & Split (Step 2): Auto-tiering of GST rates (12%/18% for rooms, 5%/18% for F&B) and CGST/SGST/IGST splits determined automatically by billing state place of supply.',
        '- Multi-Gateway WhatsApp Notifications (Step 3): Automatic guest check-in welcome menus, hash-secured checkout invoices, live KOT chef alerts, and shift closure reports.',
        '- Mobile PWA for Ground Staff (Step 5): Simplified touch-optimized layouts in English, Hindi, Kannada, Tamil, and Telugu for housekeepers (room grid checklists) and waiters (table POS ordering).',
        '- Channex Channel Manager Integration (Step 4): Superadmin API keys control panel and owner hotel/room mapping to sync rates, availability, and ingest reservations in real-time.',
        '',
        'Improved',
        '- Normalized database columns and structural model configurations.',
        '- Direct API-only OTA distribution workflow without locking vendors into an external PMS dashboard.',
    ]);
    $c->features_added = json_encode([
        'Direct UPI Payments Gateway & Intents',
        'Multi-Tier India GST Split Calculation Engine',
        'Multi-Gateway WhatsApp Notification Triggers',
        'Mobile PWA for Ground Staff (Housekeeping & Waiters)',
        'Channex Channel Manager API Integration',
    ]);
    $c->features_fixed = json_encode([]);
    $c->features_improved = json_encode([
        'Unified checkout invoicing with detailed tax breakdowns',
        'Real-time chef notifications via WhatsApp Business API',
    ]);
    $c->technical_details = json_encode([
        'Upgraded application files to v4.3.0',
        'Added cleanliness_status, channex_property_id, and channex_sync_enabled database columns',
    ]);
    $c->impact_details = json_encode([
        'Zero commission payment collection using UPI direct keys',
        '100% compliant Indian GST reports including CGST/SGST/IGST splits',
    ]);
    $c->type = 'major';
    $c->status = 'published';
    $c->show_popup = true;
    $c->is_critical = true;
    $c->release_date = '2026-07-13';
    $c->save();
    echo "SUCCESS: Created Changelog 4.3.0 with ID: " . $c->id . "\n";
}

echo "\nAll Changelogs in DB:\n";
foreach (Changelog::orderBy('id', 'desc')->get() as $log) {
    echo "ID: " . $log->id . " | Version: " . $log->version . " | Title: " . $log->title . "\n";
}
