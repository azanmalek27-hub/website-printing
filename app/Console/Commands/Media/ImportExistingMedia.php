<?php

namespace App\Console\Commands\Media;

use App\Models\MediaAsset;
use App\Services\MediaService;
use Illuminate\Console\Command;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\File\File;

class ImportExistingMedia extends Command
{
    protected $signature = 'media:import 
                           {path : Path ke directory yang mengandungi media untuk import}
                           {--user-id=1 : ID user yang akan jadi owner media}
                           {--dry-run : Pratonton sahaja tanpa import}
                           {--skip-duplicates : Skip fail yang sudah ada berdasarkan checksum}';

    protected $description = 'Import existing media files ke dalam media library';

    public function __construct(
        private readonly MediaService $mediaService
    ) {
        parent::__construct();
    }

    public function handle(): int
    {
        $path = $this->argument('path');
        $userId = (int) $this->option('user-id');
        $dryRun = $this->option('dry-run');
        $skipDuplicates = $this->option('skip-duplicates');

        if (!is_dir($path)) {
            $this->error("❌ Directory tidak wujud: {$path}");
            return Command::FAILURE;
        }

        $this->info('📁 Import Media dari Directory');
        $this->info("📂 Path: {$path}");
        $this->info("👤 User ID: {$userId}");

        if ($dryRun) {
            $this->warn('⚠️  Mode pratonton - tiada fail akan di-import');
        }

        try {
            $files = $this->scanDirectory($path);
            
            if (empty($files)) {
                $this->warn('⚠️  Tiada fail yang sesuai dijumpai untuk import.');
                return Command::SUCCESS;
            }

            $this->info("📋 Dijumpai " . count($files) . " fail untuk import:");
            
            // Tunjukkan senarai fail
            foreach (array_slice($files, 0, 10) as $file) {
                $this->line("  • " . basename($file));
            }
            
            if (count($files) > 10) {
                $remaining = count($files) - 10;
                $this->line("  ... dan {$remaining} fail lagi");
            }

            if ($dryRun) {
                $this->warn("⚠️  [DRY RUN] " . count($files) . " fail akan di-import.");
                return Command::SUCCESS;
            }

            if (!$this->confirm("Teruskan dengan import " . count($files) . " fail?")) {
                $this->info('❌ Import dibatalkan.');
                return Command::SUCCESS;
            }

            $this->importFiles($files, $userId, $skipDuplicates);

            return Command::SUCCESS;

        } catch (\Exception $e) {
            $this->error("❌ Gagal import media: {$e->getMessage()}");
            Log::error('Media import failed', [
                'path' => $path,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return Command::FAILURE;
        }
    }

    /**
     * Scan directory untuk fail yang boleh di-import
     */
    private function scanDirectory(string $path): array
    {
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp', 'avif', 'gif', 'svg', 'pdf'];
        $maxFileSize = 50 * 1024 * 1024; // 50MB
        
        $files = [];
        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($path)
        );

        foreach ($iterator as $file) {
            if ($file->isFile()) {
                $extension = strtolower($file->getExtension());
                
                // Check extension
                if (!in_array($extension, $allowedExtensions)) {
                    continue;
                }

                // Check file size
                if ($file->getSize() > $maxFileSize) {
                    $this->warn("⚠️  Skip fail terlalu besar: " . $file->getFilename());
                    continue;
                }

                $files[] = $file->getPathname();
            }
        }

        return $files;
    }

    /**
     * Import fail-fail ke media library
     */
    private function importFiles(array $files, int $userId, bool $skipDuplicates): void
    {
        $importedCount = 0;
        $skippedCount = 0;
        $failedCount = 0;

        $progressBar = $this->output->createProgressBar(count($files));
        $progressBar->start();

        foreach ($files as $filePath) {
            try {
                $file = new File($filePath);
                
                // Check for duplicates
                if ($skipDuplicates && $this->isDuplicateFile($file)) {
                    $skippedCount++;
                    $progressBar->advance();
                    continue;
                }

                // Create UploadedFile instance
                $uploadedFile = $this->createUploadedFile($file);

                // Generate title dari filename
                $title = pathinfo($file->getFilename(), PATHINFO_FILENAME);
                $title = str_replace(['_', '-'], ' ', $title);
                $title = ucwords($title);

                // Import media
                $mediaAsset = $this->mediaService->storeMedia(
                    $uploadedFile,
                    $title,
                    [
                        'alt_text' => $title, // Default alt text sama dengan title
                    ],
                    $userId
                );

                $importedCount++;

            } catch (\Exception $e) {
                $this->newLine();
                $this->error("❌ Gagal import " . basename($filePath) . ": " . $e->getMessage());
                $failedCount++;
            }

            $progressBar->advance();
        }

        $progressBar->finish();
        $this->newLine(2);

        // Summary
        $this->info("✅ Import selesai:");
        $this->info("  • Berjaya: {$importedCount}");
        
        if ($skippedCount > 0) {
            $this->warn("  • Diskip (duplicate): {$skippedCount}");
        }
        
        if ($failedCount > 0) {
            $this->error("  • Gagal: {$failedCount}");
        }
    }

    /**
     * Check jika fail adalah duplicate berdasarkan checksum
     */
    private function isDuplicateFile(File $file): bool
    {
        $checksum = hash_file('sha256', $file->getPathname());
        
        return MediaAsset::where('checksum_sha256', $checksum)->exists();
    }

    /**
     * Create UploadedFile instance dari File
     */
    private function createUploadedFile(File $file): UploadedFile
    {
        return new UploadedFile(
            $file->getPathname(),
            $file->getFilename(),
            $file->getMimeType(),
            null,
            true // test mode - bypass move validation
        );
    }
}