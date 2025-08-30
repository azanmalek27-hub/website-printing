<?php

namespace App\Console\Commands\Media;

use App\Models\MediaAsset;
use App\Services\AuditLogService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class CleanupOrphanedMedia extends Command
{
    protected $signature = 'media:cleanup-orphaned 
                           {--days=90 : Media yang tidak digunakan lebih dari X hari}
                           {--dry-run : Pratonton sahaja tanpa padam}
                           {--force : Padam tanpa confirmasi}';

    protected $description = 'Cleanup media yang tidak digunakan dan fail orphaned';

    public function __construct(
        private readonly AuditLogService $auditLogService
    ) {
        parent::__construct();
    }

    public function handle(): int
    {
        $days = (int) $this->option('days');
        $dryRun = $this->option('dry-run');
        $force = $this->option('force');

        $this->info('🧹 Memulakan pembersihan media orphaned...');
        $this->info("📅 Kriteria: Tidak digunakan selama {$days} hari");

        if ($dryRun) {
            $this->warn('⚠️  Mode pratonton - tiada fail akan dipadam');
        }

        try {
            // 1. Cleanup media assets yang tidak digunakan
            $this->cleanupUnusedMedia($days, $dryRun, $force);

            // 2. Cleanup fail fizikal yang orphaned
            $this->cleanupOrphanedFiles($dryRun, $force);

            // 3. Cleanup variants untuk media yang sudah dipadam
            $this->cleanupOrphanedVariants($dryRun, $force);

            $this->info('✅ Pembersihan selesai.');

            return Command::SUCCESS;

        } catch (\Exception $e) {
            $this->error("❌ Gagal cleanup media: {$e->getMessage()}");
            Log::error('Media cleanup failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return Command::FAILURE;
        }
    }

    /**
     * Cleanup media assets yang tidak digunakan
     */
    private function cleanupUnusedMedia(int $days, bool $dryRun, bool $force): void
    {
        $this->info('🔍 Mencari media yang tidak digunakan...');

        $cutoffDate = now()->subDays($days);

        $orphanedMedia = MediaAsset::whereDoesntHave('attachments')
                                   ->where('created_at', '<', $cutoffDate)
                                   ->with(['variants'])
                                   ->get();

        if ($orphanedMedia->isEmpty()) {
            $this->info('✅ Tiada media orphaned dijumpai.');
            return;
        }

        $this->info("📋 Dijumpai {$orphanedMedia->count()} media tidak digunakan:");

        // Tunjukkan senarai media
        foreach ($orphanedMedia as $media) {
            $ageInDays = $media->created_at->diffInDays(now());
            $this->line("  • {$media->title} ({$media->getSizeFormatted()}) - {$ageInDays} hari lalu");
        }

        if ($dryRun) {
            $this->warn("⚠️  [DRY RUN] {$orphanedMedia->count()} media akan dipadam.");
            return;
        }

        if (!$force && !$this->confirm("Padam {$orphanedMedia->count()} media ini?")) {
            $this->info('❌ Operasi dibatalkan.');
            return;
        }

        $deletedCount = 0;
        $failedCount = 0;

        foreach ($orphanedMedia as $media) {
            try {
                // Padam fail dari storage
                $this->deleteMediaFiles($media);

                // Soft delete dari database
                $media->delete();

                $this->auditLogService->log('media_orphaned_cleanup', [
                    'media_id' => $media->id,
                    'title' => $media->title,
                    'original_filename' => $media->original_filename,
                    'size_bytes' => $media->size_bytes,
                    'age_days' => $media->created_at->diffInDays(now()),
                ]);

                $deletedCount++;

            } catch (\Exception $e) {
                $this->error("❌ Gagal padam {$media->title}: {$e->getMessage()}");
                $failedCount++;
            }
        }

        $this->info("✅ Berjaya padam {$deletedCount} media.");
        
        if ($failedCount > 0) {
            $this->warn("⚠️  {$failedCount} media gagal dipadam.");
        }
    }

    /**
     * Cleanup fail fizikal yang orphaned (wujud di storage tapi tiada di database)
     */
    private function cleanupOrphanedFiles(bool $dryRun, bool $force): void
    {
        $this->info('🔍 Mencari fail orphaned di storage...');

        $disk = config('media.default_disk', 'media');
        $mediaPath = 'media/';

        try {
            $allFiles = Storage::disk($disk)->allFiles($mediaPath);
            $orphanedFiles = [];
            $totalSize = 0;

            foreach ($allFiles as $filePath) {
                // Skip jika bukan fail media (ada dalam database)
                $exists = MediaAsset::where('original_path', $filePath)
                                   ->orWhereHas('variants', function ($query) use ($filePath) {
                                       $query->where('path', $filePath);
                                   })
                                   ->exists();

                if (!$exists) {
                    $orphanedFiles[] = $filePath;
                    
                    try {
                        $fileSize = Storage::disk($disk)->size($filePath);
                        $totalSize += $fileSize;
                    } catch (\Exception $e) {
                        // File mungkin sudah tidak wujud
                    }
                }
            }

            if (empty($orphanedFiles)) {
                $this->info('✅ Tiada fail orphaned dijumpai di storage.');
                return;
            }

            $totalSizeFormatted = $this->formatBytes($totalSize);
            $this->info("📋 Dijumpai {" . count($orphanedFiles) . "} fail orphaned ({$totalSizeFormatted}):");

            // Tunjukkan senarai fail
            foreach (array_slice($orphanedFiles, 0, 10) as $file) {
                $this->line("  • {$file}");
            }

            if (count($orphanedFiles) > 10) {
                $remaining = count($orphanedFiles) - 10;
                $this->line("  ... dan {$remaining} fail lagi");
            }

            if ($dryRun) {
                $this->warn("⚠️  [DRY RUN] " . count($orphanedFiles) . " fail akan dipadam ({$totalSizeFormatted}).");
                return;
            }

            if (!$force && !$this->confirm("Padam " . count($orphanedFiles) . " fail orphaned ({$totalSizeFormatted})?")) {
                $this->info('❌ Operasi dibatalkan.');
                return;
            }

            $deletedCount = 0;
            $deletedSize = 0;

            foreach ($orphanedFiles as $filePath) {
                try {
                    $fileSize = Storage::disk($disk)->size($filePath);
                    Storage::disk($disk)->delete($filePath);
                    
                    $deletedCount++;
                    $deletedSize += $fileSize;

                } catch (\Exception $e) {
                    $this->error("❌ Gagal padam {$filePath}: {$e->getMessage()}");
                }
            }

            $deletedSizeFormatted = $this->formatBytes($deletedSize);
            $this->info("✅ Berjaya padam {$deletedCount} fail orphaned ({$deletedSizeFormatted}).");

        } catch (\Exception $e) {
            $this->error("❌ Gagal scan fail di storage: {$e->getMessage()}");
        }
    }

    /**
     * Cleanup variants yang orphaned
     */
    private function cleanupOrphanedVariants(bool $dryRun, bool $force): void
    {
        $this->info('🔍 Mencari variants orphaned...');

        // Variants tanpa media parent
        $orphanedVariantsCount = \DB::table('media_variants')
                                   ->leftJoin('media_assets', 'media_variants.media_id', '=', 'media_assets.id')
                                   ->whereNull('media_assets.id')
                                   ->count();

        if ($orphanedVariantsCount === 0) {
            $this->info('✅ Tiada variants orphaned dijumpai.');
            return;
        }

        $this->info("📋 Dijumpai {$orphanedVariantsCount} variants orphaned.");

        if ($dryRun) {
            $this->warn("⚠️  [DRY RUN] {$orphanedVariantsCount} variants akan dipadam.");
            return;
        }

        if (!$force && !$this->confirm("Padam {$orphanedVariantsCount} variants orphaned?")) {
            $this->info('❌ Operasi dibatalkan.');
            return;
        }

        $deletedCount = \DB::table('media_variants')
                          ->leftJoin('media_assets', 'media_variants.media_id', '=', 'media_assets.id')
                          ->whereNull('media_assets.id')
                          ->delete();

        $this->info("✅ Berjaya padam {$deletedCount} variants orphaned.");
    }

    /**
     * Padam fail media dan variants dari storage
     */
    private function deleteMediaFiles(MediaAsset $media): void
    {
        $disk = $media->storage_disk;

        // Padam fail original
        if (Storage::disk($disk)->exists($media->original_path)) {
            Storage::disk($disk)->delete($media->original_path);
        }

        // Padam semua variants
        foreach ($media->variants as $variant) {
            if (Storage::disk($disk)->exists($variant->path)) {
                Storage::disk($disk)->delete($variant->path);
            }
        }

        // Padam directory jika kosong
        $directory = dirname($media->original_path);
        $files = Storage::disk($disk)->files($directory);
        
        if (empty($files)) {
            Storage::disk($disk)->deleteDirectory($directory);
        }
    }

    /**
     * Format bytes untuk paparan
     */
    private function formatBytes(int $bytes): string
    {
        $units = ['B', 'KB', 'MB', 'GB'];
        
        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }
        
        return round($bytes, 2) . ' ' . $units[$i];
    }
}