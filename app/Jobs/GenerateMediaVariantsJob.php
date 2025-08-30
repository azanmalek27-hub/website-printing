<?php

namespace App\Jobs;

use App\Models\MediaAsset;
use App\Models\MediaVariant;
use App\Services\AuditLogService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class GenerateMediaVariantsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $timeout = 600; // 10 minit timeout untuk processing berat
    public int $maxExceptions = 2;

    private array $variantConfigs = [
        'thumb' => ['width' => 256, 'quality' => 85],
        'small' => ['width' => 640, 'quality' => 85], 
        'medium' => ['width' => 1280, 'quality' => 80],
        'large' => ['width' => 1920, 'quality' => 75],
    ];

    private array $outputFormats = ['jpg', 'webp', 'avif'];

    public function __construct(
        private readonly MediaAsset $mediaAsset
    ) {
        $this->onQueue('media-variants');
    }

    public function handle(AuditLogService $auditLogService): void
    {
        try {
            Log::info('Mula generate media variants', [
                'media_id' => $this->mediaAsset->id,
                'original_filename' => $this->mediaAsset->original_filename,
            ]);

            if (!$this->mediaAsset->isImage()) {
                Log::info('Skip variant generation - bukan imej', [
                    'media_id' => $this->mediaAsset->id,
                    'mime' => $this->mediaAsset->mime,
                ]);
                return;
            }

            // Padam variants sedia ada jika ada
            $this->mediaAsset->variants()->delete();

            // Generate variants untuk setiap saiz dan format
            $generatedVariants = [];

            foreach ($this->variantConfigs as $variantKey => $config) {
                foreach ($this->outputFormats as $format) {
                    try {
                        $variant = $this->generateVariant($variantKey, $format, $config);
                        if ($variant) {
                            $generatedVariants[] = $variant;
                        }
                    } catch (\Exception $e) {
                        Log::warning('Gagal generate variant', [
                            'media_id' => $this->mediaAsset->id,
                            'variant' => $variantKey,
                            'format' => $format,
                            'error' => $e->getMessage(),
                        ]);
                        
                        // Continue dengan variants lain walaupun satu gagal
                        continue;
                    }
                }
            }

            if (empty($generatedVariants)) {
                throw new \Exception('Tiada variants berjaya dijana');
            }

            $auditLogService->log(
                'media_variants_generated',
                $this->mediaAsset,
                null,
                [],
                [],
                [
                    'variants_count' => count($generatedVariants),
                    'variants' => collect($generatedVariants)->map(fn($v) => [
                        'key' => $v->variant_key,
                        'format' => $v->format,
                        'size' => $v->getSizeFormatted(),
                    ])->toArray(),
                ]
            );

            Log::info('Berjaya generate media variants', [
                'media_id' => $this->mediaAsset->id,
                'variants_count' => count($generatedVariants),
            ]);

        } catch (\Exception $e) {
            Log::error('Gagal generate media variants', [
                'media_id' => $this->mediaAsset->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            $auditLogService->log(
                'media_variants_failed',
                $this->mediaAsset,
                null,
                [],
                [],
                [
                    'error' => $e->getMessage(),
                ]
            );

            throw $e;
        }
    }

    /**
     * Generate satu variant untuk saiz dan format tertentu
     */
    private function generateVariant(string $variantKey, string $format, array $config): ?MediaVariant
    {
        // Skip AVIF jika tidak disokong (requires ImageMagick dengan support AVIF)
        if ($format === 'avif' && !$this->supportsAvif()) {
            Log::info('Skip AVIF - tidak disokong oleh sistem', [
                'media_id' => $this->mediaAsset->id,
                'variant' => $variantKey,
            ]);
            return null;
        }

        // Load image asal
        $manager = new ImageManager(new Driver());
        $originalPath = Storage::disk($this->mediaAsset->storage_disk)
                              ->path($this->mediaAsset->original_path);

        $image = $manager->read($originalPath);

        // Skip jika image sudah lebih kecil dari target width
        $originalWidth = $image->width();
        $targetWidth = $config['width'];
        
        if ($originalWidth <= $targetWidth && $variantKey !== 'thumb') {
            // Untuk size yang lebih besar dari original, copy sahaja original
            // kecuali untuk thumb yang wajib generated
            return null;
        }

        // Resize dengan maintain aspect ratio
        $image->scaleDown(width: $targetWidth);

        // Generate filename dan path
        $variantFilename = "{$variantKey}.{$format}";
        $variantPath = "{$this->mediaAsset->storage_dir}/{$variantFilename}";

        // Convert dan save
        $processedImage = $this->convertToFormat($image, $format, $config['quality']);
        
        // Save ke temporary file dahulu
        $tempPath = sys_get_temp_dir() . '/' . uniqid('media_variant_') . '.' . $format;
        $processedImage->save($tempPath);

        try {
            // Upload ke storage
            $uploaded = Storage::disk($this->mediaAsset->storage_disk)
                              ->put($variantPath, file_get_contents($tempPath));

            if (!$uploaded) {
                throw new \Exception("Gagal upload variant ke storage: {$variantPath}");
            }

            // Create database record
            $variant = MediaVariant::create([
                'media_id' => $this->mediaAsset->id,
                'variant_key' => $variantKey,
                'format' => $format,
                'width' => $processedImage->width(),
                'height' => $processedImage->height(),
                'path' => $variantPath,
                'size_bytes' => filesize($tempPath),
                'quality' => $config['quality'],
            ]);

            Log::debug('Variant generated successfully', [
                'media_id' => $this->mediaAsset->id,
                'variant' => $variantKey,
                'format' => $format,
                'size' => filesize($tempPath),
                'dimensions' => $processedImage->width() . 'x' . $processedImage->height(),
            ]);

            return $variant;

        } finally {
            // Cleanup temporary file
            if (file_exists($tempPath)) {
                unlink($tempPath);
            }
        }
    }

    /**
     * Convert image ke format tertentu
     */
    private function convertToFormat($image, string $format, int $quality)
    {
        return match($format) {
            'jpg', 'jpeg' => $image->toJpeg($quality),
            'webp' => $image->toWebp($quality),
            'avif' => $image->toAvif($quality),
            'png' => $image->toPng(),
            default => throw new \Exception("Format tidak disokong: {$format}")
        };
    }

    /**
     * Semak jika sistem sokong AVIF
     */
    private function supportsAvif(): bool
    {
        // Cara mudah - semak jika GD atau ImageMagick sokong AVIF
        if (function_exists('imageavif')) {
            return true;
        }

        if (extension_loaded('imagick')) {
            $imagick = new \Imagick();
            return in_array('AVIF', $imagick->queryFormats());
        }

        return false;
    }

    /**
     * Generate LQIP (Low Quality Image Placeholder) untuk progressive loading
     */
    private function generateLqip(): ?string
    {
        try {
            $manager = new ImageManager(new Driver());
            $originalPath = Storage::disk($this->mediaAsset->storage_disk)
                                  ->path($this->mediaAsset->original_path);

            $image = $manager->read($originalPath);

            // Scale down ke 20px width untuk LQIP
            $image->scaleDown(width: 20);

            // Convert ke base64 JPEG dengan quality rendah
            $lqipData = $image->toJpeg(20);
            
            return 'data:image/jpeg;base64,' . base64_encode($lqipData);

        } catch (\Exception $e) {
            Log::warning('Gagal generate LQIP', [
                'media_id' => $this->mediaAsset->id,
                'error' => $e->getMessage(),
            ]);
            return null;
        }
    }

    /**
     * Handle job failure
     */
    public function failed(\Throwable $exception): void
    {
        Log::error('GenerateMediaVariantsJob failed permanently', [
            'media_id' => $this->mediaAsset->id,
            'error' => $exception->getMessage(),
            'trace' => $exception->getTraceAsString(),
        ]);

        // Optionally mark media atau send notification
    }
}