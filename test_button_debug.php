<?php

require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\MediaAsset;

// Test media titles for special characters that might break JavaScript
$media = MediaAsset::take(5)->get(['id', 'title']);

echo "Testing media titles for JavaScript issues:\n";
foreach ($media as $m) {
    echo "ID: {$m->id}\n";
    echo "Title: {$m->title}\n";
    echo "addslashes(): " . addslashes($m->title) . "\n";
    echo "json_encode(): " . json_encode($m->title) . "\n";
    echo "---\n";
}