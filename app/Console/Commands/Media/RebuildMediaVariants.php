<?php

namespace App\Console\Commands\Media;

use App\Models\MediaAsset;
use App\Jobs\RebuildVariantsJob;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class RebuildMediaVariants extends Command
{
    protected $signature = 'media:rebuild-variants 
                           {--media-id=* : ID media tertentu untuk rebuild}
                           {--variant-key=* : Variant key tertentu untuk rebuild (thumb, small, medium, large)}
                           {--force : Regenerate semua variants walaupun sudah wujud}
                           {--missing-only : Hanya rebuild variants yang hilang}
                           {--queue=media-rebuild : Queue untuk menjalankan job}';

    protected $description = 'Rebuild media variants (thumbnails and different sizes/formats)';

    public function handle(): int
    {
        $this->info('🔄 Memulakan rebuild media variants...');

        // Get options
        $mediaIds = $this->option('media-id');
        $variantKeys = $this->option('variant-key');
        $force = $this->option('force');
        $missingOnly = $this->option('missing-only');
        $queue = $this->option('queue');

        try {
            if ($missingOnly) {
                // Rebuild hanya media yang tiada variants
                $this->rebuildMissingVariants($queue);
            } elseif (!empty($mediaIds)) {
                // Rebuild media tertentu sahaja
                $this->rebuildSpecificMedia($mediaIds, $variantKeys, $force, $queue);
            } else {
                // Rebuild semua media
                $this->rebuildAllMedia($variantKeys, $force, $queue);
            }

            $this->info('✅ Rebuild variants job telah dijadualkan.');
            $this->info('💡 Gunakan "php artisan queue:work" untuk memproses job.');

            return Command::SUCCESS;

        } catch (\Exception $e) {
            $this->error("❌ Gagal rebuild variants: {$e->getMessage()}");
            Log::error('Media rebuild variants failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return Command::FAILURE;
        }
    }

    /**
     * Rebuild variants untuk media tertentu
     */
    private function rebuildSpecificMedia(array $mediaIds, array $variantKeys, bool $force, string $queue): void
    {
        $media = MediaAsset::whereIn('id', $mediaIds)
                          ->images()
                          ->active()
                          ->get();

        if ($media->isEmpty()) {
            $this->warn('⚠️  Tiada media dijumpai dengan ID yang diberikan.');
            return;
        }

        $this->info("📋 Dijumpai {$media->count()} media untuk rebuild.");

        if ($this->confirm('Teruskan dengan rebuild?')) {
            $job = RebuildVariantsJob::rebuildFor(
                $media,
                !empty($variantKeys) ? $variantKeys : null,
                $force
            );

            $job->onQueue($queue);
            dispatch($job);

            $this->info("🚀 Job rebuild variants telah dijadualkan untuk {$media->count()} media.");
        }
    }

    /**
     * Rebuild semua media variants
     */
    private function rebuildAllMedia(?array $variantKeys, bool $force, string $queue): void
    {
        $totalMedia = MediaAsset::images()->active()->count();

        if ($totalMedia === 0) {
            $this->warn('⚠️  Tiada media imej dijumpai untuk rebuild.');
            return;
        }

        $this->info("📋 Dijumpai {$totalMedia} imej untuk rebuild variants.");

        if (!$force && !$this->confirm("Teruskan dengan rebuild {$totalMedia} media?")) {
            $this->info('❌ Operasi dibatalkan.');
            return;
        }

        $job = RebuildVariantsJob::rebuildAll($variantKeys, $force);
        $job->onQueue($queue);
        dispatch($job);

        $this->info("🚀 Job rebuild variants telah dijadualkan untuk semua media.");
    }

    /**
     * Rebuild hanya media yang tiada variants
     */
    private function rebuildMissingVariants(string $queue): void
    {
        $this->info('🔍 Mencari media tanpa variants...');

        $mediaWithoutVariants = MediaAsset::images()
                                        ->active()
                                        ->whereDoesntHave('variants')
                                        ->get();

        if ($mediaWithoutVariants->isEmpty()) {
            $this->info('✅ Semua media sudah mempunyai variants.');
            return;
        }

        $this->info("📋 Dijumpai {$mediaWithoutVariants->count()} media tanpa variants.");

        if ($this->confirm('Teruskan dengan rebuild variants yang hilang?')) {
            $job = RebuildVariantsJob::rebuildMissing();
            $job->onQueue($queue);
            dispatch($job);

            $this->info("🚀 Job rebuild variants telah dijadualkan untuk {$mediaWithoutVariants->count()} media.");
        }
    }
}