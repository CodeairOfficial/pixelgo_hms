<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Changelog;

$existing = Changelog::where('version', '4.2.0')->first();
if ($existing) {
    echo "Changelog 4.2.0 already exists with ID: " . $existing->id . "\n";
} else {
    $c = new Changelog();
    $c->version = '4.2.0';
    $c->title = 'Enterprise Release v4.2.0 - Landing Page & UI/UX Perfection Suite';
    $c->summary = 'Redesigned landing page with continuous hardware-accelerated right-to-left brand logos carousel, pixel-perfect section header alignments, centered blog layout, responsive comparison table CTA buttons, and upgraded core version to v4.2.0.';
    $c->content = implode("\n", [
        'Enterprise Release v4.2.0 - Landing Page & UI/UX Perfection Suite',
        'Release Date: 2026-07-11',
        '',
        'Added',
        '- Continuous right-to-left brand logos marquee carousel with hardware-accelerated GPU animations (translate3d) and interactive hover pause.',
        '- Responsive Comparison Table footer CTA: Added a dedicated desktop & tablet footer row placing Get Started Free precisely underneath the PixelGo HMS column, while preserving mobile layout.',
        '- Upgraded core platform version and dependencies from v4.1.0 to v4.2.0.',
        '',
        'Improved',
        '- Section Header Alignment: Refactored global section headers from bottom-aligned (align-items: end) to top-aligned (align-items: flex-start) and calibrated description top margins so section descriptions start exactly on the top horizontal line of section headings.',
        '- Blog Detail Page Polish: Centered blog hero headings, breadcrumbs, tags, and social sharing bars across all screen sizes for balanced editorial aesthetics.',
        '- CSS rendering order in landing page templates to ensure style pushes and keyframes execute before DOM rendering.',
        '',
        'Fixed',
        '- Static brand logo grid rendering due to missing @stack(\'style\') directive in landing master layout.',
        '- Vertical misalignment between section titles and descriptions in Why Operators Switch and Platform Performance sections.',
        '- Left-skewed layout on blog details page.',
    ]);
    $c->features_added = json_encode([
        'Right-to-Left Hardware-Accelerated Brand Logos Marquee Carousel',
        'Responsive Comparison Table (\'Why Operators Switch\') Footer CTA Row',
        'Core System Version & Configuration Upgrade to v4.2.0',
    ]);
    $c->features_fixed = json_encode([
        'Static brand logos grid animation failure (@stack style missing)',
        'Heading and description vertical line offset misalignment',
        'Comparison table mobile vs. desktop button placement',
    ]);
    $c->features_improved = json_encode([
        'Precision top-aligned section headers & descriptions across landing page',
        'Centered blog hero, breadcrumbs, and tags layout',
        'CSS keyframe injection and style block hierarchy in home & landing templates',
    ]);
    $c->technical_details = json_encode([
        'Upgraded systemDetails() in helpers.php, config/app.php, and composer.json to v4.2.0',
        'Applied GPU-optimized translate3d(-50%, 0, 0) continuous infinite scroll animation to .logos-track',
        'Created dedicated table tfoot button cell structure with conditional responsive display toggles',
    ]);
    $c->impact_details = json_encode([
        'Immersive and dynamic first impression on pixelgo.live landing page with animated brand proof',
        'Zero layout shift or awkward text offsets between headings and descriptive copy',
        'Conversion-optimized CTA button positioning directly under PixelGo column comparison features',
    ]);
    $c->type = 'major';
    $c->status = 'published';
    $c->show_popup = true;
    $c->is_critical = true;
    $c->release_date = '2026-07-11';
    $c->save();
    echo "SUCCESS: Created Changelog 4.2.0 with ID: " . $c->id . "\n";
}

echo "\nLatest 5 Changelogs in DB:\n";
foreach (Changelog::orderBy('id', 'desc')->take(5)->get() as $log) {
    echo "ID: " . $log->id . " | Version: " . $log->version . " | Title: " . $log->title . "\n";
}
