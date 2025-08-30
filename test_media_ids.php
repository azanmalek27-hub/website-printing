<?php

require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\MediaAsset;

echo "MediaAssets: " . MediaAsset::count() . "\n";

MediaAsset::take(3)->get(['id', 'title'])->each(function($m) {
    echo "ID: {$m->id}, Title: {$m->title}\n";
});