<?php

$sourcePath = __DIR__ . '/app/Http/Controllers/User';
$apiPath = __DIR__ . '/app/Http/Controllers/Api/User';

function convertUserToApi($sourceCode) {
    // Change namespace
    $sourceCode = preg_replace('/namespace App\\\\Http\\\\Controllers\\\\User(.*?);/', 'namespace App\Http\Controllers\Api\User$1;', $sourceCode);
    
    // Remove $pageTitle, $emptyMessage
    $sourceCode = preg_replace('/\$pageTitle\s*=\s*.*?;/', '', $sourceCode);
    $sourceCode = preg_replace('/\$emptyMessage\s*=\s*.*?;/', '', $sourceCode);
    
    // view(..., compact(...)) -> responseSuccess
    $sourceCode = preg_replace_callback('/return\s+view\([^,]+,\s*compact\((.*?)\)\);/s', function($matches) {
        $vars = str_replace(["'", '"', ' '], '', $matches[1]);
        $varArray = explode(',', $vars);
        $compactMap = [];
        foreach ($varArray as $v) {
            if ($v === 'pageTitle' || $v === 'emptyMessage') continue;
            if (empty($v)) continue;
            $compactMap[] = "'$v' => \$$v";
        }
        $arrStr = implode(', ', $compactMap);
        return "return responseSuccess('success', ['Data fetched successfully'], [$arrStr]);";
    }, $sourceCode);

    // plain return view(...)
    $sourceCode = preg_replace('/return\s+view\([^\)]+\);/s', "return responseSuccess('success', ['Data fetched successfully']);", $sourceCode);

    // $notify -> responseSuccess / responseError
    $sourceCode = preg_replace_callback('/\$notify\[\]\s*=\s*\[\s*[\'"](success|error)[\'"]\s*,\s*([^\]]+)\s*\];\s*return\s+(back\(\)|redirect\([^)]*\)|to_route\([^)]*\))(->withNotify\(\$notify\))?;/is', function($matches) {
        $type = strtolower($matches[1]);
        $msg = trim($matches[2]);
        if ($type === 'error') {
            return "return responseError('validation_error', [$msg]);";
        } else {
            return "return responseSuccess('success', [$msg]);";
        }
    }, $sourceCode);

    // bare $notify[] without returns
    $sourceCode = preg_replace_callback('/\$notify\[\]\s*=\s*\[\s*[\'"](success|error)[\'"]\s*,\s*([^\]]+)\s*\];/i', function($matches) {
        $type = strtolower($matches[1]);
        $msg = trim($matches[2]);
        if ($type === 'error') {
            return "return responseError('validation_error', [$msg]);";
        } else {
            return "return responseSuccess('success', [$msg]);";
        }
    }, $sourceCode);

    // withErrors()->withInput() -> responseError
    $sourceCode = preg_replace('/return\s+back\(\)->withErrors\((.*?)\)->withInput\(\);/s', "return responseError('validation_error', [strval($1)]);", $sourceCode);
    
    // fallbacks
    $sourceCode = preg_replace('/return\s+(back\(\)|redirect\([^)]*\)|to_route\([^)]*\))->withNotify\([^)]+\);/s', "return responseSuccess('success', ['Action completed']);", $sourceCode);
    $sourceCode = preg_replace('/return\s+(back\(\)|redirect\([^)]*\)|to_route\([^)]*\))->with\([^)]+\);/s', "return responseSuccess('success', ['Action completed']);", $sourceCode);
    $sourceCode = preg_replace('/return\s+(back\(\)|redirect\([^)]*\)|to_route\([^)]*\));/s', "return responseSuccess('success', ['Action completed']);", $sourceCode);

    return $sourceCode;
}

if (!is_dir($sourcePath)) {
    echo "No User controller directory found, maybe they are called Guest?\n";
} else {
    $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($sourcePath));
    $convertedCount = 0;

    foreach ($iterator as $file) {
        if ($file->isDir()) continue;
        if ($file->getExtension() !== 'php') continue;

        $realPath = $file->getRealPath();
        $relativePath = str_replace(realpath($sourcePath), '', $realPath);
        
        // skip Auth controllers
        if (strpos($relativePath, 'Auth') !== false) continue;

        $apiFilePath = $apiPath . $relativePath;
        $sourceCode = file_get_contents($realPath);
        $apiCode = convertUserToApi($sourceCode);

        if (!is_dir(dirname($apiFilePath))) {
            mkdir(dirname($apiFilePath), 0755, true);
        }
        
        file_put_contents($apiFilePath, $apiCode);
        $convertedCount++;
        echo "Converted User: " . str_replace('\\', '/', $relativePath) . "\n";
    }
    echo "Total $convertedCount User controllers ported to API.\n";
}
