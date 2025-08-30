<?php

namespace App\Http\Controllers;

use App\Models\ArtworkFile;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Http\UploadedFile;

class ArtworkFileController extends Controller
{
    public function index(Request $request)
    {
        $query = ArtworkFile::with(['orderItem.order', 'user']);

        if ($request->has('status') && $request->status !== '') {
            $query->where('status', $request->status);
        }

        if ($request->has('user_id') && $request->user_id !== '') {
            $query->where('user_id', $request->user_id);
        }

        $artworkFiles = $query->orderBy('created_at', 'desc')->paginate(20);

        return view('admin.artwork-files.index', compact('artworkFiles'));
    }

    public function show(ArtworkFile $artworkFile)
    {
        $artworkFile->load(['orderItem.order', 'user']);
        
        return view('admin.artwork-files.show', compact('artworkFile'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'order_item_id' => 'required|exists:order_items,id',
            'artwork_files.*' => 'required|file|mimes:jpg,jpeg,png,gif,pdf,ai,eps,psd|max:51200' // 50MB max
        ]);

        $orderItem = OrderItem::findOrFail($request->order_item_id);
        
        if (Auth::id() !== $orderItem->order->user_id) {
            abort(403, 'Unauthorized to upload files for this order.');
        }

        $uploadedFiles = [];

        foreach ($request->file('artwork_files') as $file) {
            $artworkFile = $this->processFileUpload($file, $orderItem);
            $uploadedFiles[] = $artworkFile;
        }

        return response()->json([
            'success' => true,
            'message' => count($uploadedFiles) . ' file(s) uploaded successfully.',
            'files' => $uploadedFiles
        ]);
    }

    public function updateStatus(Request $request, ArtworkFile $artworkFile)
    {
        $request->validate([
            'status' => 'required|in:pending,approved,rejected,revision_needed',
            'admin_notes' => 'nullable|string|max:1000',
            'revision_notes' => 'nullable|string|max:1000',
            'is_print_ready' => 'boolean'
        ]);

        $artworkFile->update([
            'status' => $request->status,
            'admin_notes' => $request->admin_notes,
            'revision_notes' => $request->revision_notes,
            'is_print_ready' => $request->boolean('is_print_ready', false)
        ]);

        $orderItem = $artworkFile->orderItem;
        $this->updateOrderItemStatus($orderItem);

        return response()->json([
            'success' => true,
            'message' => 'Artwork file status updated successfully.',
            'status' => $artworkFile->status
        ]);
    }

    public function destroy(ArtworkFile $artworkFile)
    {
        if (Auth::id() !== $artworkFile->user_id && !Auth::user()->hasRole(['admin', 'super-admin'])) {
            abort(403, 'Unauthorized to delete this file.');
        }

        Storage::delete([
            $artworkFile->file_path,
            $artworkFile->thumbnail_path,
            $artworkFile->preview_path
        ]);

        $artworkFile->delete();

        return response()->json([
            'success' => true,
            'message' => 'Artwork file deleted successfully.'
        ]);
    }

    public function download(ArtworkFile $artworkFile)
    {
        if (!Storage::exists($artworkFile->file_path)) {
            abort(404, 'File not found.');
        }

        return Storage::download($artworkFile->file_path, $artworkFile->original_name);
    }

    private function processFileUpload(UploadedFile $file, OrderItem $orderItem): ArtworkFile
    {
        $originalName = $file->getClientOriginalName();
        $fileName = Str::random(40) . '.' . $file->getClientOriginalExtension();
        $filePath = 'artwork-files/' . $fileName;
        
        $file->storeAs('artwork-files', $fileName, 'public');
        
        $fileSize = $file->getSize();
        $mimeType = $file->getMimeType();
        $fileType = $file->getClientOriginalExtension();

        $dimensions = null;
        $thumbnailPath = null;
        $previewPath = null;

        if (strpos($mimeType, 'image/') === 0) {
            $dimensions = $this->getImageDimensions($file);
            $thumbnailPath = $this->createThumbnail($file, $fileName);
            $previewPath = $this->createPreview($file, $fileName);
        }

        $metadata = $this->extractMetadata($file, $mimeType);

        return ArtworkFile::create([
            'order_item_id' => $orderItem->id,
            'user_id' => Auth::id(),
            'original_name' => $originalName,
            'file_path' => $filePath,
            'file_type' => $fileType,
            'mime_type' => $mimeType,
            'file_size' => $fileSize,
            'dimensions' => $dimensions,
            'status' => 'pending',
            'thumbnail_path' => $thumbnailPath,
            'preview_path' => $previewPath,
            'metadata' => $metadata
        ]);
    }

    private function getImageDimensions(UploadedFile $file): ?array
    {
        try {
            $imageInfo = getimagesize($file->getPathname());
            if ($imageInfo) {
                return [
                    'width' => $imageInfo[0],
                    'height' => $imageInfo[1],
                    'dpi' => 300 // Default DPI, can be enhanced with EXIF data
                ];
            }
        } catch (\Exception $e) {
            // Handle error
        }

        return null;
    }

    private function createThumbnail(UploadedFile $file, string $fileName): ?string
    {
        try {
            if (!strpos($file->getMimeType(), 'image/') === 0) {
                return null;
            }

            $thumbnailName = 'thumb_' . pathinfo($fileName, PATHINFO_FILENAME) . '.jpg';
            $thumbnailPath = 'artwork-files/thumbnails/' . $thumbnailName;
            
            // Create thumbnail directory if it doesn't exist
            $fullThumbnailDir = storage_path('app/public/artwork-files/thumbnails');
            if (!file_exists($fullThumbnailDir)) {
                mkdir($fullThumbnailDir, 0755, true);
            }
            
            // Create image resource from uploaded file
            $sourceImage = null;
            $imageInfo = getimagesize($file->getPathname());
            
            switch ($imageInfo['mime']) {
                case 'image/jpeg':
                    $sourceImage = imagecreatefromjpeg($file->getPathname());
                    break;
                case 'image/png':
                    $sourceImage = imagecreatefrompng($file->getPathname());
                    break;
                case 'image/gif':
                    $sourceImage = imagecreatefromgif($file->getPathname());
                    break;
                default:
                    return null;
            }
            
            if (!$sourceImage) {
                return null;
            }
            
            // Calculate new dimensions while maintaining aspect ratio
            $originalWidth = imagesx($sourceImage);
            $originalHeight = imagesy($sourceImage);
            $targetSize = 200;
            
            if ($originalWidth > $originalHeight) {
                $newWidth = $targetSize;
                $newHeight = ($originalHeight * $targetSize) / $originalWidth;
            } else {
                $newHeight = $targetSize;
                $newWidth = ($originalWidth * $targetSize) / $originalHeight;
            }
            
            // Create thumbnail image
            $thumbnail = imagecreatetruecolor($newWidth, $newHeight);
            imagecopyresampled($thumbnail, $sourceImage, 0, 0, 0, 0, $newWidth, $newHeight, $originalWidth, $originalHeight);
            
            // Save thumbnail as JPEG
            $fullThumbnailPath = storage_path('app/public/' . $thumbnailPath);
            imagejpeg($thumbnail, $fullThumbnailPath, 85);
            
            // Clean up memory
            imagedestroy($sourceImage);
            imagedestroy($thumbnail);
            
            return $thumbnailPath;
        } catch (\Exception $e) {
            return null;
        }
    }

    private function createPreview(UploadedFile $file, string $fileName): ?string
    {
        try {
            if (!strpos($file->getMimeType(), 'image/') === 0) {
                return null;
            }

            $previewName = 'preview_' . pathinfo($fileName, PATHINFO_FILENAME) . '.jpg';
            $previewPath = 'artwork-files/previews/' . $previewName;
            
            // Create preview directory if it doesn't exist
            $fullPreviewDir = storage_path('app/public/artwork-files/previews');
            if (!file_exists($fullPreviewDir)) {
                mkdir($fullPreviewDir, 0755, true);
            }
            
            // Create image resource from uploaded file
            $sourceImage = null;
            $imageInfo = getimagesize($file->getPathname());
            
            switch ($imageInfo['mime']) {
                case 'image/jpeg':
                    $sourceImage = imagecreatefromjpeg($file->getPathname());
                    break;
                case 'image/png':
                    $sourceImage = imagecreatefrompng($file->getPathname());
                    break;
                case 'image/gif':
                    $sourceImage = imagecreatefromgif($file->getPathname());
                    break;
                default:
                    return null;
            }
            
            if (!$sourceImage) {
                return null;
            }
            
            // Calculate new dimensions while maintaining aspect ratio
            $originalWidth = imagesx($sourceImage);
            $originalHeight = imagesy($sourceImage);
            $targetSize = 800;
            
            if ($originalWidth > $originalHeight) {
                $newWidth = $targetSize;
                $newHeight = ($originalHeight * $targetSize) / $originalWidth;
            } else {
                $newHeight = $targetSize;
                $newWidth = ($originalWidth * $targetSize) / $originalHeight;
            }
            
            // Don't upscale smaller images
            if ($originalWidth <= $targetSize && $originalHeight <= $targetSize) {
                $newWidth = $originalWidth;
                $newHeight = $originalHeight;
            }
            
            // Create preview image
            $preview = imagecreatetruecolor($newWidth, $newHeight);
            imagecopyresampled($preview, $sourceImage, 0, 0, 0, 0, $newWidth, $newHeight, $originalWidth, $originalHeight);
            
            // Save preview as JPEG
            $fullPreviewPath = storage_path('app/public/' . $previewPath);
            imagejpeg($preview, $fullPreviewPath, 90);
            
            // Clean up memory
            imagedestroy($sourceImage);
            imagedestroy($preview);
            
            return $previewPath;
        } catch (\Exception $e) {
            return null;
        }
    }

    private function extractMetadata(UploadedFile $file, string $mimeType): array
    {
        $metadata = [
            'original_size' => $file->getSize(),
            'upload_time' => now()->toISOString(),
        ];

        if (strpos($mimeType, 'image/') === 0) {
            try {
                $exif = exif_read_data($file->getPathname());
                if ($exif) {
                    $metadata['exif'] = [
                        'camera' => $exif['Model'] ?? null,
                        'software' => $exif['Software'] ?? null,
                        'color_space' => $exif['ColorSpace'] ?? null,
                    ];
                }
            } catch (\Exception $e) {
                // EXIF not available
            }
        }

        return $metadata;
    }

    private function updateOrderItemStatus(OrderItem $orderItem): void
    {
        $artworkFiles = $orderItem->artworkFiles;
        
        if ($artworkFiles->isEmpty()) {
            $orderItem->update(['artwork_status' => 'pending']);
            return;
        }

        $allApproved = $artworkFiles->every(fn($file) => $file->status === 'approved');
        $anyRejected = $artworkFiles->contains(fn($file) => $file->status === 'rejected');
        $anyRevisionNeeded = $artworkFiles->contains(fn($file) => $file->status === 'revision_needed');

        if ($allApproved) {
            $orderItem->update(['artwork_status' => 'approved']);
        } elseif ($anyRejected || $anyRevisionNeeded) {
            $orderItem->update(['artwork_status' => 'revision_requested']);
        } else {
            $orderItem->update(['artwork_status' => 'reviewing']);
        }
    }
}