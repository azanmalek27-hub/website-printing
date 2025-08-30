<?php

namespace App\Services;

use App\Models\ArtworkFile;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Facades\Image;

class ArtworkPreflightService
{
    private array $allowedMimeTypes = [
        'image/jpeg', 'image/png', 'image/gif', 'image/bmp', 'image/tiff',
        'application/pdf', 'image/svg+xml', 
        'application/postscript', // AI/EPS files
        'application/x-photoshop', 'image/vnd.adobe.photoshop' // PSD files
    ];

    private int $maxFileSize = 104857600; // 100MB in bytes
    private array $printReadyFormats = ['pdf', 'ai', 'eps', 'psd', 'tiff'];

    public function processUpload(UploadedFile $file, int $userId, array $printSpecs = []): array
    {
        $validationResult = $this->validateFile($file);
        if (!$validationResult['valid']) {
            return $validationResult;
        }

        // Store file
        $storedPath = $this->storeFile($file, $userId);
        
        // Analyze file
        $analysis = $this->analyzeFile($storedPath, $file, $printSpecs);
        
        // Create database record
        $artworkFile = $this->createArtworkRecord($file, $storedPath, $userId, $analysis);
        
        return [
            'success' => true,
            'artwork_file' => $artworkFile,
            'analysis' => $analysis,
            'recommendations' => $this->generateRecommendations($analysis, $printSpecs)
        ];
    }

    private function validateFile(UploadedFile $file): array
    {
        $errors = [];

        // Check file size
        if ($file->getSize() > $this->maxFileSize) {
            $errors[] = 'Saiz fail terlalu besar. Maksimum 100MB dibenarkan.';
        }

        // Check MIME type
        if (!in_array($file->getMimeType(), $this->allowedMimeTypes)) {
            $errors[] = 'Format fail tidak disokong. Sila gunakan JPG, PNG, PDF, AI, EPS atau PSD.';
        }

        // Check if file is corrupted
        try {
            $file->openFile('r');
        } catch (\Exception $e) {
            $errors[] = 'Fail rosak atau tidak dapat dibaca.';
        }

        return [
            'valid' => empty($errors),
            'errors' => $errors
        ];
    }

    private function storeFile(UploadedFile $file, int $userId): string
    {
        $filename = time() . '_' . $userId . '_' . $file->getClientOriginalName();
        $path = $file->storeAs("artwork/{$userId}", $filename, 'private');
        
        return $path;
    }

    private function analyzeFile(string $storedPath, UploadedFile $file, array $printSpecs = []): array
    {
        $fullPath = Storage::disk('private')->path($storedPath);
        $extension = strtolower($file->getClientOriginalExtension());
        
        $analysis = [
            'filename' => $file->getClientOriginalName(),
            'size_bytes' => $file->getSize(),
            'size_mb' => round($file->getSize() / 1024 / 1024, 2),
            'mime_type' => $file->getMimeType(),
            'extension' => $extension,
            'is_print_ready' => in_array($extension, $this->printReadyFormats),
            'created_at' => now(),
            'issues' => [],
            'warnings' => [],
            'info' => []
        ];

        // Analyze based on file type
        if (in_array($file->getMimeType(), ['image/jpeg', 'image/png', 'image/gif', 'image/bmp'])) {
            $analysis = array_merge($analysis, $this->analyzeImageFile($fullPath, $printSpecs));
        } elseif ($file->getMimeType() === 'application/pdf') {
            $analysis = array_merge($analysis, $this->analyzePdfFile($fullPath, $printSpecs));
        } elseif ($extension === 'svg') {
            $analysis = array_merge($analysis, $this->analyzeSvgFile($fullPath));
        }

        // Generate thumbnail if possible
        if (in_array($file->getMimeType(), ['image/jpeg', 'image/png', 'image/gif'])) {
            $analysis['thumbnail_path'] = $this->generateThumbnail($fullPath, $storedPath);
        }

        return $analysis;
    }

    private function analyzeImageFile(string $filePath, array $printSpecs = []): array
    {
        try {
            $imageInfo = getimagesize($filePath);
            $image = Image::make($filePath);
            
            $analysis = [
                'width_px' => $imageInfo[0],
                'height_px' => $imageInfo[1],
                'resolution_dpi' => $this->extractDpi($filePath),
                'color_mode' => $this->detectColorMode($image),
                'has_transparency' => $this->hasTransparency($imageInfo[2]),
            ];

            // Calculate print dimensions at 300 DPI
            $analysis['print_width_inches'] = round($analysis['width_px'] / 300, 2);
            $analysis['print_height_inches'] = round($analysis['height_px'] / 300, 2);
            
            // Quality checks
            $this->checkImageQuality($analysis, $printSpecs);
            
            return $analysis;

        } catch (\Exception $e) {
            return [
                'error' => 'Gagal menganalisis fail imej: ' . $e->getMessage()
            ];
        }
    }

    private function analyzePdfFile(string $filePath, array $printSpecs = []): array
    {
        $analysis = [
            'is_print_ready' => true,
            'info' => ['PDF adalah format yang sesuai untuk printing profesional.']
        ];

        try {
            // Basic PDF analysis - would need additional libraries for detailed analysis
            $analysis['file_type'] = 'PDF Document';
            
            // Check if PDF has security restrictions
            if ($this->pdfHasRestrictions($filePath)) {
                $analysis['warnings'][] = 'PDF mempunyai sekatan keselamatan yang mungkin menghalang printing.';
            }
            
        } catch (\Exception $e) {
            $analysis['warnings'][] = 'Tidak dapat menganalisis PDF secara lengkap.';
        }

        return $analysis;
    }

    private function analyzeSvgFile(string $filePath): array
    {
        $analysis = [
            'is_vector' => true,
            'scalable' => true,
            'info' => ['SVG adalah format vektor yang boleh diskala tanpa kehilangan kualiti.']
        ];

        try {
            $svgContent = file_get_contents($filePath);
            
            // Check for embedded images
            if (strpos($svgContent, '<image') !== false) {
                $analysis['warnings'][] = 'SVG mengandungi imej embedded yang mungkin mengurangkan kualiti.';
            }
            
            // Check for complex effects
            if (preg_match('/(filter|gradient|mask)/', $svgContent)) {
                $analysis['warnings'][] = 'SVG mengandungi kesan kompleks yang mungkin tidak dicetak dengan sempurna.';
            }
            
        } catch (\Exception $e) {
            $analysis['warnings'][] = 'Tidak dapat menganalisis SVG secara lengkap.';
        }

        return $analysis;
    }

    private function checkImageQuality(array &$analysis, array $printSpecs = []): void
    {
        $dpi = $analysis['resolution_dpi'] ?? 72;
        $widthPx = $analysis['width_px'];
        $heightPx = $analysis['height_px'];
        
        // Check resolution
        if ($dpi < 150) {
            $analysis['issues'][] = 'Resolusi rendah (' . $dpi . ' DPI). Minimum 150 DPI untuk kualiti printing yang baik.';
        } elseif ($dpi < 300) {
            $analysis['warnings'][] = 'Resolusi sederhana (' . $dpi . ' DPI). 300 DPI disyorkan untuk kualiti terbaik.';
        } else {
            $analysis['info'][] = 'Resolusi tinggi (' . $dpi . ' DPI) - sesuai untuk printing kualiti tinggi.';
        }

        // Check dimensions against print specs if provided
        if (!empty($printSpecs['width_inches']) && !empty($printSpecs['height_inches'])) {
            $requiredWidth = $printSpecs['width_inches'] * 300; // 300 DPI standard
            $requiredHeight = $printSpecs['height_inches'] * 300;
            
            if ($widthPx < $requiredWidth || $heightPx < $requiredHeight) {
                $analysis['warnings'][] = "Saiz imej mungkin terlalu kecil untuk saiz printing yang dikehendaki. 
                                         Disyorkan: {$requiredWidth}x{$requiredHeight}px, 
                                         Sebenar: {$widthPx}x{$heightPx}px";
            }
        }

        // Check color mode
        if ($analysis['color_mode'] === 'RGB' && ($printSpecs['print_type'] ?? '') === 'professional') {
            $analysis['warnings'][] = 'Imej dalam mod RGB. CMYK disyorkan untuk printing profesional.';
        }

        // Check file size vs quality
        $analysis['size_mb'] = $analysis['size_mb'] ?? 0;
        if ($analysis['size_mb'] < 1 && ($widthPx > 1000 || $heightPx > 1000)) {
            $analysis['warnings'][] = 'Saiz fail kecil untuk resolusi tinggi - mungkin terlalu banyak compression.';
        }
    }

    private function extractDpi(string $filePath): int
    {
        try {
            $image = Image::make($filePath);
            $exif = $image->exif();
            
            if (isset($exif['XResolution'])) {
                return (int) $exif['XResolution'];
            }
            
            return 72; // Default DPI
        } catch (\Exception $e) {
            return 72;
        }
    }

    private function detectColorMode(object $image): string
    {
        // Simplified color mode detection
        try {
            $colorspace = $image->getCore()->getColorspace();
            return strtoupper($colorspace);
        } catch (\Exception $e) {
            return 'RGB'; // Default assumption
        }
    }

    private function hasTransparency(int $imageType): bool
    {
        return in_array($imageType, [IMAGETYPE_PNG, IMAGETYPE_GIF]);
    }

    private function pdfHasRestrictions(string $filePath): bool
    {
        // Basic check - would need PDF parser library for detailed analysis
        try {
            $content = file_get_contents($filePath, false, null, 0, 1024);
            return strpos($content, '/Encrypt') !== false;
        } catch (\Exception $e) {
            return false;
        }
    }

    private function generateThumbnail(string $fullPath, string $storedPath): string
    {
        try {
            $thumbnailPath = str_replace('artwork/', 'artwork/thumbnails/', $storedPath);
            $thumbnailDir = dirname(Storage::disk('private')->path($thumbnailPath));
            
            if (!is_dir($thumbnailDir)) {
                mkdir($thumbnailDir, 0755, true);
            }
            
            $image = Image::make($fullPath);
            $image->resize(300, 300, function ($constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            });
            
            $image->save(Storage::disk('private')->path($thumbnailPath), 85);
            
            return $thumbnailPath;
        } catch (\Exception $e) {
            return '';
        }
    }

    private function createArtworkRecord(UploadedFile $file, string $storedPath, int $userId, array $analysis): ArtworkFile
    {
        return ArtworkFile::create([
            'user_id' => $userId,
            'original_filename' => $file->getClientOriginalName(),
            'stored_filename' => basename($storedPath),
            'file_path' => $storedPath,
            'thumbnail_path' => $analysis['thumbnail_path'] ?? null,
            'mime_type' => $file->getMimeType(),
            'file_size' => $file->getSize(),
            'analysis_data' => $analysis,
            'status' => $this->determineInitialStatus($analysis),
            'is_print_ready' => $analysis['is_print_ready'] ?? false
        ]);
    }

    private function determineInitialStatus(array $analysis): string
    {
        if (!empty($analysis['issues'])) {
            return 'needs_revision';
        } elseif (!empty($analysis['warnings'])) {
            return 'review_required';
        } else {
            return 'approved';
        }
    }

    private function generateRecommendations(array $analysis, array $printSpecs = []): array
    {
        $recommendations = [];

        // Resolution recommendations
        if (($analysis['resolution_dpi'] ?? 72) < 300) {
            $recommendations[] = [
                'type' => 'quality',
                'title' => 'Tingkatkan Resolusi',
                'description' => 'Sila upload imej dengan resolusi minimum 300 DPI untuk hasil printing terbaik.',
                'priority' => 'high'
            ];
        }

        // Format recommendations
        if (!($analysis['is_print_ready'] ?? false)) {
            $recommendations[] = [
                'type' => 'format',
                'title' => 'Format Print-Ready',
                'description' => 'Untuk hasil terbaik, gunakan format PDF, AI, EPS, atau PSD dengan resolusi tinggi.',
                'priority' => 'medium'
            ];
        }

        // Color mode recommendations
        if (($analysis['color_mode'] ?? '') === 'RGB' && ($printSpecs['print_type'] ?? '') === 'professional') {
            $recommendations[] = [
                'type' => 'color',
                'title' => 'Tukar ke CMYK',
                'description' => 'Untuk printing profesional, tukar imej ke mod warna CMYK.',
                'priority' => 'medium'
            ];
        }

        // Size recommendations
        if (!empty($analysis['warnings'])) {
            foreach ($analysis['warnings'] as $warning) {
                if (strpos($warning, 'saiz') !== false) {
                    $recommendations[] = [
                        'type' => 'size',
                        'title' => 'Periksa Saiz Imej',
                        'description' => $warning,
                        'priority' => 'medium'
                    ];
                }
            }
        }

        return $recommendations;
    }

    public function generateProof(ArtworkFile $artworkFile, array $proofSettings = []): array
    {
        try {
            $proofPath = $this->createDigitalProof($artworkFile, $proofSettings);
            
            $artworkFile->update([
                'proof_path' => $proofPath,
                'proof_generated_at' => now(),
                'status' => 'proof_ready'
            ]);

            return [
                'success' => true,
                'proof_path' => $proofPath,
                'message' => 'Digital proof berjaya dijana.'
            ];

        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Gagal menjana digital proof: ' . $e->getMessage()
            ];
        }
    }

    private function createDigitalProof(ArtworkFile $artworkFile, array $settings = []): string
    {
        $originalPath = Storage::disk('private')->path($artworkFile->file_path);
        $proofPath = str_replace('artwork/', 'artwork/proofs/', $artworkFile->file_path);
        $proofDir = dirname(Storage::disk('private')->path($proofPath));
        
        if (!is_dir($proofDir)) {
            mkdir($proofDir, 0755, true);
        }

        // Create proof based on file type
        if (in_array($artworkFile->mime_type, ['image/jpeg', 'image/png'])) {
            return $this->createImageProof($originalPath, $proofPath, $settings);
        }

        // For other formats, copy original for now
        Storage::disk('private')->copy($artworkFile->file_path, $proofPath);
        return $proofPath;
    }

    private function createImageProof(string $originalPath, string $proofPath, array $settings = []): string
    {
        $image = Image::make($originalPath);
        
        // Add proof watermark
        $this->addProofWatermark($image);
        
        // Apply proof settings
        if (isset($settings['show_bleed'])) {
            $this->addBleedMarks($image);
        }
        
        if (isset($settings['show_cut_marks'])) {
            $this->addCutMarks($image);
        }
        
        $image->save(Storage::disk('private')->path($proofPath), 90);
        
        return $proofPath;
    }

    private function addProofWatermark(object $image): void
    {
        $image->text('DIGITAL PROOF', $image->width() / 2, $image->height() / 2, function($font) {
            $font->file(public_path('fonts/arial.ttf'));
            $font->size(48);
            $font->color([255, 255, 255, 0.3]);
            $font->align('center');
            $font->valign('middle');
            $font->angle(45);
        });
    }

    private function addBleedMarks(object $image): void
    {
        // Add 3mm bleed area indication (simplified)
        $bleedSize = 11; // approximately 3mm at 96 DPI
        
        $image->rectangle(0, 0, $image->width(), $bleedSize, function ($draw) {
            $draw->background('rgba(255, 0, 0, 0.2)');
        });
    }

    private function addCutMarks(object $image): void
    {
        // Add corner cut marks (simplified)
        $markSize = 20;
        $color = [0, 0, 0, 1];
        
        // Top-left
        $image->line(0, $markSize, $markSize, $markSize, function ($draw) use ($color) {
            $draw->color($color);
            $draw->width(2);
        });
        
        $image->line($markSize, 0, $markSize, $markSize, function ($draw) use ($color) {
            $draw->color($color);
            $draw->width(2);
        });
    }
}