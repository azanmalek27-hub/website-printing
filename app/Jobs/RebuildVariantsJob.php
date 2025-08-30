<?php

namespace App\Jobs;

use App\Models\MediaAsset;
use App\Services\AuditLogService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\Eloquent\Collection;

class RebuildVariantsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $timeout = 3600; // 1 jam untuk batch processing
    public int $maxExceptions = 1;

    public function __construct(
        private readonly ?Collection $mediaAssets = null,
        private readonly ?array $variantKeys = null,
        private readonly bool $forceRegenerate = false
    ) {
        $this->onQueue('media-rebuild');
    }

    public function handle(AuditLogService $auditLogService): void
    {
        try {
            $mediaQuery = $this->mediaAssets 
                ? collect($this->mediaAssets)
                : MediaAsset::images()->active();

            $totalMedia = $mediaQuery->count();
            
            Log::info('Mula rebuild media variants', [
                'total_media' => $totalMedia,
                'variant_keys' => $this->variantKeys,
                'force_regenerate' => $this->forceRegenerate,
            ]);

            $processed = 0;
            $failed = 0;
            $skipped = 0;

            $mediaQuery->chunk(50, function (Collection $mediaAssets) use (&$processed, &$failed, &$skipped) {
                foreach ($mediaAssets as $mediaAsset) {
                    try {
                        $result = $this->processMediaAsset($mediaAsset);
                        
                        switch ($result) {
                            case 'processed':
                                $processed++;
                                break;
                            case 'skipped':
                                $skipped++;
                                break;
                            case 'failed':
                                $failed++;
                                break;
                        }

                    } catch (\Exception $e) {
                        $failed++;
                        Log::error('Gagal rebuild variants untuk media', [
                            'media_id' => $mediaAsset->id,
                            'error' => $e->getMessage(),
                        ]);
                    }
                }

                // Progress log setiap chunk
                Log::info('Rebuild variants progress', [
                    'processed' => $processed,
                    'failed' => $failed,
                    'skipped' => $skipped,
                ]);
            });

            $auditLogService->log('variants_rebuild_completed', [
                'total_media' => $totalMedia,
                'processed' => $processed,
                'failed' => $failed,
                'skipped' => $skipped,
                'variant_keys' => $this->variantKeys,
                'force_regenerate' => $this->forceRegenerate,
            ]);

            Log::info('Rebuild media variants selesai', [
                'total_media' => $totalMedia,
                'processed' => $processed,
                'failed' => $failed,
                'skipped' => $skipped,
            ]);

        } catch (\Exception $e) {
            Log::error('Gagal rebuild media variants', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            $auditLogService->log('variants_rebuild_failed', [
                'error' => $e->getMessage(),
            ]);

            throw $e;
        }
    }

    /**
     * Process satu media asset
     */
    private function processMediaAsset(MediaAsset $mediaAsset): string
    {
        if (!$mediaAsset->isImage()) {
            return 'skipped';
        }

        // Semak jika perlu regenerate
        if (!$this->forceRegenerate && $this->hasValidVariants($mediaAsset)) {
            Log::debug('Skip regenerate - variants sudah wujud', [
                'media_id' => $mediaAsset->id,
            ]);
            return 'skipped';
        }

        // Queue job untuk generate variants
        GenerateMediaVariantsJob::dispatch($mediaAsset);

        Log::debug('Queued variant generation', [
            'media_id' => $mediaAsset->id,
            'title' => $mediaAsset->title,
        ]);

        return 'processed';
    }

    /**
     * Semak jika media sudah ada variants yang sah
     */
    private function hasValidVariants(MediaAsset $mediaAsset): bool
    {
        $requiredVariants = $this->variantKeys ?? array_keys([
            'thumb' => 256,
            'small' => 640,
            'medium' => 1280,
            'large' => 1920,
        ]);

        foreach ($requiredVariants as $variantKey) {
            $hasVariant = $mediaAsset->variants()
                                    ->where('variant_key', $variantKey)
                                    ->exists();

            if (!$hasVariant) {
                return false;
            }
        }

        return true;
    }

    /**
     * Create job untuk rebuild semua media variants
     */
    public static function rebuildAll(
        array $variantKeys = null, 
        bool $forceRegenerate = false
    ): self {
        return new self(null, $variantKeys, $forceRegenerate);
    }

    /**
     * Create job untuk rebuild variants untuk media tertentu sahaja
     */
    public static function rebuildFor(
        Collection $mediaAssets,
        array $variantKeys = null,
        bool $forceRegenerate = false
    ): self {
        return new self($mediaAssets, $variantKeys, $forceRegenerate);
    }

    /**
     * Create job untuk rebuild variants yang hilang sahaja
     */
    public static function rebuildMissing(): self
    {
        $mediaWithMissingVariants = MediaAsset::images()
            ->active()
            ->whereDoesntHave('variants')
            ->get();

        return new self($mediaWithMissingVariants, null, false);
    }

    /**
     * Handle job failure
     */
    public function failed(\Throwable $exception): void
    {
        Log::error('RebuildVariantsJob failed permanently', [
            'error' => $exception->getMessage(),
            'trace' => $exception->getTraceAsString(),
        ]);

        // Send notification ke admins tentang job failure
    }
}