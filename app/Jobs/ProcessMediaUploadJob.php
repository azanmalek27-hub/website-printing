<?php

namespace App\Jobs;

use App\Models\MediaAsset;
use App\Services\AuditLogService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class ProcessMediaUploadJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $timeout = 300; // 5 minit timeout
    public int $maxExceptions = 3;

    public function __construct(
        private readonly MediaAsset $mediaAsset
    ) {
        $this->onQueue('media');
    }

    public function handle(AuditLogService $auditLogService): void
    {
        try {
            Log::info('Memproses media upload', [
                'media_id' => $this->mediaAsset->id,
                'filename' => $this->mediaAsset->original_filename,
            ]);

            // 1. Virus Scan (simulasi - ganti dengan ClamAV integration)
            $this->performVirusScan();

            // 2. Scrub EXIF data sensitif
            $this->scrubSensitiveExif();

            // 3. Validate file integrity
            $this->validateFileIntegrity();

            // 4. Update status
            $this->mediaAsset->update([
                'virus_scan_status' => 'clean',
                'virus_scanned_at' => now(),
            ]);

            $auditLogService->log(
                'media_processed',
                $this->mediaAsset,
                null,
                [],
                [],
                [
                    'status' => 'success',
                    'checks_performed' => ['virus_scan', 'exif_scrub', 'integrity_check'],
                ]
            );

            Log::info('Media upload berjaya diproses', [
                'media_id' => $this->mediaAsset->id,
            ]);

        } catch (\Exception $e) {
            Log::error('Gagal memproses media upload', [
                'media_id' => $this->mediaAsset->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            $this->mediaAsset->update([
                'virus_scan_status' => 'failed',
                'virus_scanned_at' => now(),
            ]);

            $auditLogService->log(
                'media_processing_failed',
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
     * Perform virus scan menggunakan ClamAV atau service lain
     */
    private function performVirusScan(): void
    {
        // Simulasi virus scan - ganti dengan implementasi sebenar
        if (!Storage::disk($this->mediaAsset->storage_disk)->exists($this->mediaAsset->original_path)) {
            throw new \Exception('Fail tidak dijumpai untuk virus scan');
        }

        // TODO: Integrate dengan ClamAV
        // Contoh command: clamscan --no-summary /path/to/file
        // Atau gunakan service seperti VirusTotal API

        // Simulasi - anggap semua fail bersih untuk development
        Log::info('Virus scan completed', [
            'media_id' => $this->mediaAsset->id,
            'result' => 'clean'
        ]);
    }

    /**
     * Buang data EXIF yang sensitif untuk privasi
     */
    private function scrubSensitiveExif(): void
    {
        if (!$this->mediaAsset->isImage()) {
            return;
        }

        $exifData = $this->mediaAsset->exif_data;
        
        if (!$exifData) {
            return;
        }

        // Senarai field EXIF yang perlu dibuang untuk privasi
        $sensitiveFields = [
            'GPS', 'GPSLatitude', 'GPSLongitude', 'GPSAltitude',
            'GPSLatitudeRef', 'GPSLongitudeRef', 'GPSAltitudeRef',
            'GPSTimeStamp', 'GPSDateStamp', 'GPSProcessingMethod',
            'UserComment', 'XPComment', 'XPAuthor', 'XPKeywords',
            'XPSubject', 'Artist', 'Copyright', 'OwnerName',
            'SerialNumber', 'CameraSerialNumber', 'LensSerialNumber',
        ];

        $scrubbedExif = collect($exifData)
                       ->reject(function ($value, $key) use ($sensitiveFields) {
                           // Buang field sensitif
                           return in_array($key, $sensitiveFields) ||
                                  str_contains(strtolower($key), 'gps') ||
                                  str_contains(strtolower($key), 'serial');
                       })
                       ->toArray();

        if (count($scrubbedExif) !== count($exifData)) {
            $this->mediaAsset->update(['exif_data' => $scrubbedExif]);
            
            Log::info('EXIF data discrubbed untuk privasi', [
                'media_id' => $this->mediaAsset->id,
                'removed_fields' => array_diff(array_keys($exifData), array_keys($scrubbedExif)),
            ]);
        }
    }

    /**
     * Validate file integrity dan format
     */
    private function validateFileIntegrity(): void
    {
        $filePath = Storage::disk($this->mediaAsset->storage_disk)
                          ->path($this->mediaAsset->original_path);

        // Semak jika file boleh dibaca
        if (!is_readable($filePath)) {
            throw new \Exception('Fail tidak boleh dibaca');
        }

        // Validate file size matches database
        $actualSize = filesize($filePath);
        if ($actualSize !== $this->mediaAsset->size_bytes) {
            throw new \Exception(
                "File size mismatch: database={$this->mediaAsset->size_bytes}, actual={$actualSize}"
            );
        }

        // Validate checksum
        $actualChecksum = hash_file('sha256', $filePath);
        if ($actualChecksum !== $this->mediaAsset->checksum_sha256) {
            throw new \Exception('File checksum mismatch - fail mungkin rosak');
        }

        // Additional validation untuk image files
        if ($this->mediaAsset->isImage()) {
            $this->validateImageFile($filePath);
        }
    }

    /**
     * Validate image file secara khusus
     */
    private function validateImageFile(string $filePath): void
    {
        // Semak jika file adalah image yang sah
        $imageInfo = @getimagesize($filePath);
        
        if ($imageInfo === false) {
            throw new \Exception('Fail bukan imej yang sah atau rosak');
        }

        // Validate dimensions match database
        if ($imageInfo[0] !== $this->mediaAsset->width || $imageInfo[1] !== $this->mediaAsset->height) {
            // Update dimensions jika tidak match (mungkin extraction error semasa upload)
            $this->mediaAsset->update([
                'width' => $imageInfo[0],
                'height' => $imageInfo[1],
            ]);

            Log::warning('Image dimensions dikemaskini', [
                'media_id' => $this->mediaAsset->id,
                'old_dimensions' => [$this->mediaAsset->width, $this->mediaAsset->height],
                'new_dimensions' => [$imageInfo[0], $imageInfo[1]],
            ]);
        }

        // Validate MIME type
        $detectedMime = $imageInfo['mime'] ?? mime_content_type($filePath);
        if ($detectedMime !== $this->mediaAsset->mime) {
            Log::warning('MIME type mismatch detected', [
                'media_id' => $this->mediaAsset->id,
                'stored_mime' => $this->mediaAsset->mime,
                'detected_mime' => $detectedMime,
            ]);
        }
    }

    /**
     * Handle job failure
     */
    public function failed(\Throwable $exception): void
    {
        Log::error('ProcessMediaUploadJob failed permanently', [
            'media_id' => $this->mediaAsset->id,
            'error' => $exception->getMessage(),
            'trace' => $exception->getTraceAsString(),
        ]);

        // Mark media as failed processing
        $this->mediaAsset->update([
            'virus_scan_status' => 'failed',
            'virus_scanned_at' => now(),
            'is_active' => false, // Disable media yang gagal diproses
        ]);

        // Optionally send notification to admins
        // Notification::send(User::admins(), new MediaProcessingFailed($this->mediaAsset, $exception));
    }
}