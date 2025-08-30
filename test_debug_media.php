<?php

require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\MediaAsset;
use App\Models\User;

// Test find media
$media = MediaAsset::find(1);
echo "Media ID 1: " . ($media ? $media->title : 'Not found') . "\n";

// Test find user for auth
$user = User::first();
echo "First user: " . ($user ? $user->email : 'No user found') . "\n";

// Test if Media policies exist
try {
    $policy = new App\Policies\MediaAssetPolicy();
    echo "MediaAssetPolicy exists\n";
} catch (Exception $e) {
    echo "MediaAssetPolicy error: " . $e->getMessage() . "\n";
}