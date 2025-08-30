<?php

require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\MediaAsset;
use App\Services\MediaService;

echo "Testing MediaService delete functionality...\n";

// Find a media asset to test with
$media = MediaAsset::first();

if (!$media) {
    echo "No media assets found to test\n";
    exit;
}

echo "Found media: ID={$media->id}, Title='{$media->title}'\n";
echo "File exists at: " . $media->getOriginalUrl() . "\n";

// Test if MediaService has deleteMedia method
$mediaService = app(MediaService::class);

if (method_exists($mediaService, 'deleteMedia')) {
    echo "✓ MediaService has deleteMedia method\n";
} else {
    echo "✗ MediaService missing deleteMedia method\n";
}

// Check if routes are properly defined
echo "\nTesting route generation...\n";
echo "Delete URL would be: " . url('/admin/media/' . $media->id) . "\n";
echo "Edit URL would be: " . url('/admin/media/' . $media->id . '/edit') . "\n";