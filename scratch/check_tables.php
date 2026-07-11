<?php
require __DIR__ . '/../core/vendor/autoload.php';
$app = require_once __DIR__ . '/../core/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

try {
    $hasContact = Schema::hasTable('contact_submissions');
    $hasBlog = Schema::hasTable('blog_posts');

    echo "--- Database Status Check ---\n";
    echo "Table 'contact_submissions' exists: " . ($hasContact ? "YES (" . DB::table('contact_submissions')->count() . " rows)" : "NO") . "\n";
    echo "Table 'blog_posts' exists: " . ($hasBlog ? "YES (" . DB::table('blog_posts')->count() . " rows)" : "NO") . "\n";

    if ($hasBlog) {
        echo "\nSample Blog Posts:\n";
        foreach (DB::table('blog_posts')->take(3)->get() as $p) {
            echo "- [{$p->id}] {$p->title} ({$p->category}) - Published: {$p->is_published}\n";
        }
    }
} catch (Exception $e) {
    echo "Error checking DB: " . $e->getMessage() . "\n";
}
