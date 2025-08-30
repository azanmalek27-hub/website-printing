<?php

require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\MediaAsset;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;

echo "Syncing New Media Files to Public Directory\n";
echo "==========================================\n";

$disk = Storage::disk('media');
$syncCount = 0;

// Get all media assets that might need syncing
$mediaAssets = MediaAsset::all();

foreach ($mediaAssets as $media) {
    $storagePath = $disk->path($media->original_path);
    $publicPath = public_path('storage/' . $media->original_path);
    
    // Check if file exists in storage but not in public
    if (file_exists($storagePath) && !file_exists($publicPath)) {
        echo "Syncing: {$media->title}\n";
        echo "  From: {$storagePath}\n";
        echo "  To: {$publicPath}\n";
        
        // Create destination directory if it doesn't exist
        $publicDir = dirname($publicPath);
        if (!File::exists($publicDir)) {
            File::makeDirectory($publicDir, 0755, true);
            echo "  Created directory: {$publicDir}\n";
        }
        
        // Copy the file
        try {
            if (File::copy($storagePath, $publicPath)) {
                echo "  ✅ File synced successfully!\n";
                $syncCount++;
            } else {
                echo "  ❌ Failed to sync file\n";
            }
        } catch (Exception $e) {
            echo "  ❌ Error: " . $e->getMessage() . "\n";
        }
        
        echo "\n";
    }
}

echo "Summary: {$syncCount} files synced.\n";

// Also sync any missing directories
echo "\nSyncing missing directories...\n";

$storageMediaDir = storage_path('app/public');
$publicStorageDir = public_path('storage');

function syncDirectory($source, $dest, $basePath = '') {
    $synced = 0;
    
    if (!is_dir($source)) {
        return $synced;
    }
    
    $items = scandir($source);
    foreach ($items as $item) {
        if ($item === '.' || $item === '..') continue;
        
        $sourcePath = $source . DIRECTORY_SEPARATOR . $item;
        $destPath = $dest . DIRECTORY_SEPARATOR . $item;
        
        if (is_dir($sourcePath)) {
            // Create directory if it doesn't exist
            if (!is_dir($destPath)) {
                mkdir($destPath, 0755, true);
            }
            // Recursively sync subdirectories
            $synced += syncDirectory($sourcePath, $destPath, $basePath . '/' . $item);
        } else {
            // Copy file if it doesn't exist in destination
            if (!file_exists($destPath)) {
                if (copy($sourcePath, $destPath)) {
                    echo "Synced file: {$basePath}/{$item}\n";
                    $synced++;
                }
            }
        }
    }
    
    return $synced;
}

$additionalSynced = syncDirectory($storageMediaDir, $publicStorageDir);
echo "Additional files synced: {$additionalSynced}\n";

echo "\nTotal files synced: " . ($syncCount + $additionalSynced) . "\n";
echo "Sync completed!\n";