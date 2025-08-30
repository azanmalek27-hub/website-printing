<?php

require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\MediaAsset;
use Illuminate\Support\Facades\Storage;

echo "Debug New Upload Issue\n";
echo "=====================\n";

// Get latest media assets (last 5)
$latestMedia = MediaAsset::orderBy('created_at', 'desc')->take(5)->get();

echo "Latest 5 media assets:\n";
foreach ($latestMedia as $media) {
    echo "\nMedia: {$media->title}\n";
    echo "Created: {$media->created_at}\n";
    echo "Path in DB: {$media->original_path}\n";
    
    // Check if file exists in storage
    $disk = Storage::disk('media');
    $existsInStorage = $disk->exists($media->original_path);
    echo "Exists in storage: " . ($existsInStorage ? 'YES' : 'NO') . "\n";
    
    // Check if file exists in public
    $publicPath = public_path('storage/' . $media->original_path);
    $existsInPublic = file_exists($publicPath);
    echo "Exists in public: " . ($existsInPublic ? 'YES' : 'NO') . "\n";
    
    // Get storage path
    $storagePath = $disk->path($media->original_path);
    $existsInStorageFile = file_exists($storagePath);
    echo "Storage file path: {$storagePath}\n";
    echo "Storage file exists: " . ($existsInStorageFile ? 'YES' : 'NO') . "\n";
    
    // Test URL
    $url = $media->getOriginalUrl();
    echo "Generated URL: {$url}\n";
    
    // Test HTTP access
    $context = stream_context_create([
        'http' => [
            'method' => 'HEAD',
            'timeout' => 3,
            'ignore_errors' => true
        ]
    ]);
    $headers = @get_headers($url, 1, $context);
    $httpStatus = $headers ? $headers[0] : 'Unable to connect';
    echo "HTTP Status: {$httpStatus}\n";
    
    echo str_repeat('-', 50) . "\n";
}

// Check directory permissions
echo "\nDirectory Information:\n";
$storageDir = storage_path('app/public');
$publicDir = public_path('storage');

echo "Storage directory: {$storageDir}\n";
echo "Storage dir exists: " . (is_dir($storageDir) ? 'YES' : 'NO') . "\n";
echo "Storage dir writable: " . (is_writable($storageDir) ? 'YES' : 'NO') . "\n";

echo "Public directory: {$publicDir}\n";
echo "Public dir exists: " . (is_dir($publicDir) ? 'YES' : 'NO') . "\n";
echo "Public dir writable: " . (is_writable($publicDir) ? 'YES' : 'NO') . "\n";

if (is_link($publicDir)) {
    $target = readlink($publicDir);
    echo "Public dir is symlink to: {$target}\n";
    echo "Symlink target exists: " . (is_dir($target) ? 'YES' : 'NO') . "\n";
}

// Check if we can create a test file
echo "\nTesting file creation...\n";
$testFile = $storageDir . '/test_' . time() . '.txt';
$testContent = "Test file created at " . date('Y-m-d H:i:s');

if (file_put_contents($testFile, $testContent)) {
    echo "Test file created successfully: {$testFile}\n";
    
    // Check if it appears in public
    $testPublicFile = $publicDir . '/test_' . time() . '.txt';
    $existsInPublicTest = file_exists($testPublicFile);
    echo "Test file appears in public: " . ($existsInPublicTest ? 'YES' : 'NO') . "\n";
    
    // Clean up
    unlink($testFile);
    if ($existsInPublicTest) {
        unlink($testPublicFile);
    }
    echo "Test file cleaned up.\n";
} else {
    echo "Failed to create test file!\n";
}