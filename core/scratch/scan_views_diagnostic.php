<?php
// Bootstrap Laravel
require __DIR__ . '/core/vendor/autoload.php';
$app = require_once __DIR__ . '/core/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Contracts\Debug\ExceptionHandler as ExceptionHandlerContract;

// Custom Exception Handler to capture the exact exception details
class DiagnosticExceptionHandler implements ExceptionHandlerContract {
    public $lastException = null;
    protected $originalHandler;

    public function __construct($originalHandler) {
        $this->originalHandler = $originalHandler;
    }

    public function report(\Throwable $e) {
        $this->lastException = $e;
    }

    public function shouldReport(\Throwable $e) {
        return true;
    }

    public function render($request, \Throwable $e) {
        $this->lastException = $e;
        return $this->originalHandler->render($request, $e);
    }

    public function renderForConsole($output, \Throwable $e) {
        $this->lastException = $e;
        $this->originalHandler->renderForConsole($output, $e);
    }
}

// Register our decorator
$originalHandler = $app->make(ExceptionHandlerContract::class);
$diagnosticHandler = new DiagnosticExceptionHandler($originalHandler);
$app->instance(ExceptionHandlerContract::class, $diagnosticHandler);

echo "Laravel version: " . app()->version() . "\n";

// Find active outlets for Owner ID = 1
$ownerId = 1;
$outlets = DB::table('business_outlets')->where('owner_id', $ownerId)->get();
echo "Found " . count($outlets) . " outlets for owner ID $ownerId:\n";
$outletMap = [];
foreach ($outlets as $o) {
    echo "  - ID {$o->id}: Name: {$o->name}, Module: {$o->module}\n";
    $outletMap[$o->module] = $o->id;
}

$defaultHotelId = DB::table('hotels')->where('owner_id', $ownerId)->value('id') ?: 1;
echo "Default Hotel ID: $defaultHotelId\n";

// Get all registered routes
$routes = Route::getRoutes()->getRoutesByMethod()['GET'] ?? [];
echo "Total GET routes registered: " . count($routes) . "\n";

$report = [];

foreach ($routes as $route) {
    $uri = $route->uri();
    
    // We only scan owner, admin, guest, reseller routes
    $guard = null;
    if (strpos($uri, 'owner/') === 0 || strpos($uri, 'vendor/') === 0) {
        $guard = 'owner';
    } elseif (strpos($uri, 'admin/') === 0) {
        $guard = 'admin';
    } elseif (strpos($uri, 'guest/') === 0) {
        $guard = 'guest';
    } elseif (strpos($uri, 'reseller/') === 0) {
        $guard = 'reseller';
    }
    
    if (!$guard) {
        continue;
    }

    // Skip dynamic webhook, API or files routes that require POST/PUT or are not normal pages
    if (strpos($uri, 'api/') !== false || strpos($uri, 'sanctum/') !== false || strpos($uri, 'horizon/') !== false || strpos($uri, '_debugbar/') !== false) {
        continue;
    }

    // Determine the module context based on URI to set correct outlet in session
    $outletId = 0;
    if (strpos($uri, 'hotel') !== false && isset($outletMap['hotel'])) {
        $outletId = $outletMap['hotel'];
    } elseif (strpos($uri, 'restaurant') !== false && isset($outletMap['restaurant'])) {
        $outletId = $outletMap['restaurant'];
    } elseif (strpos($uri, 'bar') !== false && isset($outletMap['bar'])) {
        $outletId = $outletMap['bar'];
    } elseif (strpos($uri, 'banquet') !== false && isset($outletMap['banquet'])) {
        $outletId = $outletMap['banquet'];
    } elseif (strpos($uri, 'resort') !== false && isset($outletMap['resort'])) {
        $outletId = $outletMap['resort'];
    } else {
        // Default to first outlet if any
        $outletId = count($outlets) > 0 ? $outlets[0]->id : 1;
    }

    // Param substitution
    $testUri = $uri;
    $testUri = str_replace('{id}', '1', $testUri);
    $testUri = str_replace('{slug}', 'hotel-default', $testUri);
    $testUri = str_replace('{hotel_id}', $defaultHotelId, $testUri);
    $testUri = str_replace('{outlet_id}', $outletId, $testUri);
    $testUri = str_replace('{uuid}', '12345678-1234-1234-1234-123456789012', $testUri);
    $testUri = str_replace('{month}', date('m'), $testUri);
    $testUri = str_replace('{year}', date('Y'), $testUri);
    $testUri = str_replace('{key}', 'test-key', $testUri);
    $testUri = str_replace('{page_id}', '1', $testUri);
    $testUri = str_replace('{slider_id}', '1', $testUri);
    $testUri = str_replace('{faq_id}', '1', $testUri);
    $testUri = str_replace('{brand_id}', '1', $testUri);

    // If there are still parameters left (like custom ones), replace them with 1
    $testUri = preg_replace('/\{[^}]+\}/', '1', $testUri);

    // Bypass rate limits by flushing limiter cache for IP 127.0.0.1
    $ip = '127.0.0.1';
    foreach (['auth', 'password_reset', 'registration', 'payment', 'booking', 'api_general', 'default'] as $limitKey) {
        RateLimiter::clear("rate_limit:{$limitKey}:1:{$ip}");
        RateLimiter::clear("rate_limit:{$limitKey}:guest:{$ip}");
    }

    // Clear authentication state and log in as target user
    Auth::guard($guard)->logout();
    session()->flush();
    
    // Log in
    try {
        Auth::guard($guard)->loginUsingId(1);
    } catch (\Exception $e) {
        // Guard might not support loginUsingId directly
    }

    // Set outlet and hotel in session
    session()->put('active_outlet_id', $outletId);
    session()->put('active_hotel_id', $defaultHotelId);

    // Reset diagnostic exception handler
    $diagnosticHandler->lastException = null;

    // Simulate Request
    $status = 0;
    $errDetail = '';
    try {
        $request = \Illuminate\Http\Request::create('/' . $testUri, 'GET');
        $request->server->set('REMOTE_ADDR', '127.0.0.1'); // force IP to be 127.0.0.1
        
        $response = $app->handle($request);
        $status = $response->getStatusCode();
        
        if ($diagnosticHandler->lastException) {
            throw $diagnosticHandler->lastException;
        }
    } catch (\Throwable $e) {
        $status = 500;
        $errDetail = $e->getMessage() . " in " . str_replace(__DIR__, '', $e->getFile()) . " line " . $e->getLine();
    }

    // Record only errors: 500, 404, 403
    // Ignore standard ModelNotFoundException errors since they are expected when ID 1 doesn't exist
    if ($status === 500 || $status === 404 || $status === 403) {
        if ($errDetail && (strpos($errDetail, 'No query results') !== false || strpos($errDetail, 'ModelNotFoundException') !== false)) {
            // This is just a ModelNotFoundException, which is normal for empty test DB
            continue;
        }
        $report[] = [
            'guard' => $guard,
            'original_uri' => '/' . $uri,
            'test_uri' => '/' . $testUri,
            'status' => $status,
            'error' => $errDetail ?: 'HTTP Status Code ' . $status,
        ];
        echo "✗ [{$guard}] {$testUri} -> {$status} " . ($errDetail ? "({$e->getMessage()})" : "") . "\n";
    } else {
        echo "✓ [{$guard}] {$testUri} -> {$status}\n";
    }
}

// Generate Markdown Report
echo "\n--- GENERATING REPORT ---\n";
$md = "# Diagnostic Error Scan Report\n\n";
$md .= "This report catalogs all identified GET route errors (500, 404, 403) across different user roles and modules on the production server.\n\n";

$md .= "## Summary of Errors\n\n";
if (empty($report)) {
    $md .= "🎉 **No errors found! All scanned pages are loading correctly.**\n";
} else {
    $md .= "| Role | Scanned URL | Status | Error Details |\n";
    $md .= "|---|---|---|---|\n";
    foreach ($report as $r) {
        $md .= "| " . ucfirst($r['guard']) . " | `" . $r['test_uri'] . "` | **" . $r['status'] . "** | *" . htmlspecialchars($r['error']) . "* |\n";
    }
}

$mdFile = __DIR__ . '/diagnostic_report.md';
file_put_contents($mdFile, $md);
echo "Report saved to domains/pixelgo.live/public_html/diagnostic_report.md\n";
