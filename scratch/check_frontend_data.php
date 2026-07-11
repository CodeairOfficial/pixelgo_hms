<?php
// Quick check what data exists for brand and feature in Frontend table
require __DIR__ . '/../core/bootstrap/app.php';
$app = app();
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->handle(Illuminate\Http\Request::capture());

$brands = \App\Models\Frontend::where('data_keys', 'like', 'brand%')->get();
$features = \App\Models\Frontend::where('data_keys', 'like', 'feature%')->get();

echo "=== BRAND DATA ===\n";
echo "Count: " . $brands->count() . "\n";
foreach($brands as $b) {
    echo "  key={$b->data_keys} tempname={$b->tempname}\n";
    echo "  values=" . json_encode($b->data_values) . "\n\n";
}

echo "\n=== FEATURE DATA ===\n";
echo "Count: " . $features->count() . "\n";
foreach($features as $f) {
    echo "  key={$f->data_keys} tempname={$f->tempname}\n";
    echo "  values=" . json_encode($f->data_values) . "\n\n";
}
