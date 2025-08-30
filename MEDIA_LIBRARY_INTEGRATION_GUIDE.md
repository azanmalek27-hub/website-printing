# Media Library Enterprise - Panduan Integrasi

## 📋 Ringkasan

Media Library Enterprise adalah sistem pengurusan media yang komprehensif untuk aplikasi Laravel. Ia menyokong bulk upload, pengurusan aset, tagging, transformasi automatik, dan integrasi mudah dengan entiti lain.

## 🚀 Pemasangan & Setup

### 1. Dependencies

Pastikan dependencies berikut dipasang dalam `composer.json`:

```bash
composer install intervention/image
composer install league/flysystem-aws-s3-v3  # Jika menggunakan S3
```

### 2. Environment Configuration

Tambah konfigurasi berikut dalam `.env`:

```env
# Media Storage Configuration
MEDIA_STORAGE_DISK=s3
MEDIA_CDN_URL=https://cdn.yourdomain.com
MEDIA_MAX_FILE_SIZE=52428800  # 50MB dalam bytes
MEDIA_ALLOWED_MIMES=image/jpeg,image/png,image/webp,image/avif,image/gif,image/svg+xml,application/pdf

# Queue Configuration untuk Media Processing
QUEUE_CONNECTION=redis
HORIZON_QUEUE_MEDIA=media
HORIZON_QUEUE_MEDIA_VARIANTS=media-variants
HORIZON_QUEUE_MEDIA_REBUILD=media-rebuild

# Virus Scanning (Opsional)
CLAMAV_ENABLED=false
CLAMAV_PATH=/usr/bin/clamscan

# CDN Configuration
CDN_SIGNED_URL_EXPIRE_MINUTES=15
```

### 3. Database Migration

Jalankan migrations untuk mencipta jadual media:

```bash
php artisan migrate
```

### 4. Storage Configuration

Update `config/filesystems.php` untuk media disk:

```php
'disks' => [
    // ... existing disks
    
    'media' => [
        'driver' => 's3',
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION'),
        'bucket' => env('AWS_BUCKET'),
        'url' => env('AWS_URL'),
        'endpoint' => env('AWS_ENDPOINT'),
        'use_path_style_endpoint' => env('AWS_USE_PATH_STYLE_ENDPOINT', false),
        'visibility' => 'public',
    ],
],
```

### 5. Queue Configuration

Setup queue workers untuk memproses media jobs:

```bash
# config/horizon.php
'environments' => [
    'production' => [
        'media' => [
            'connection' => 'redis',
            'queue' => ['media'],
            'balance' => 'auto',
            'processes' => 3,
            'tries' => 3,
        ],
        'media-variants' => [
            'connection' => 'redis',
            'queue' => ['media-variants'],
            'balance' => 'auto',
            'processes' => 2,
            'tries' => 2,
        ],
        // ...
    ],
],
```

### 6. Role & Permissions Setup

Pastikan role dan permissions untuk media sudah di-setup:

```php
// database/seeders/RoleAndPermissionSeeder.php

// Permissions
Permission::create(['name' => 'media.viewAny']);
Permission::create(['name' => 'media.view']);
Permission::create(['name' => 'media.create']);
Permission::create(['name' => 'media.update']);
Permission::create(['name' => 'media.delete']);
Permission::create(['name' => 'media.attach']);

// Roles
$superAdmin = Role::create(['name' => 'super-admin']);
$admin = Role::create(['name' => 'admin']);
$marketing = Role::create(['name' => 'marketing']);

// Assign permissions
$superAdmin->givePermissionTo(Permission::all());
$admin->givePermissionTo(['media.viewAny', 'media.view', 'media.create', 'media.update', 'media.attach']);
$marketing->givePermissionTo(['media.viewAny', 'media.view', 'media.create', 'media.update', 'media.attach']);
```

## 🔧 Integrasi dengan Model Lain

### 1. Tambah Trait ke Model

Untuk model yang perlu media attachments, tambah trait `HasMediaAttachments`:

```php
<?php

namespace App\Models;

use App\Models\Traits\HasMediaAttachments;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasMediaAttachments;
    
    // ... model code
}
```

### 2. Gunakan Helper Methods

```php
// Attach single media ke produk
$product = Product::find(1);
$media = MediaAsset::find(123);

$product->attachMedia($media, 'cover'); // slot: cover, gallery, dll

// Attach multiple media
$product->syncMediaForSlot('gallery', [123, 456, 789]);

// Get media
$coverImage = $product->getMediaBySlot('cover')->first();
$galleryImages = $product->getMediaBySlot('gallery');

// Get main media
$mainImage = $product->getMainMedia();

// Get media URL dengan variant
$thumbnailUrl = $product->getMainImageUrl('thumb', 'webp');
$mediumUrl = $product->getMainImageUrl('medium', 'webp');
```

## 🎨 UI Integration

### 1. Include Media Picker Component

Dalam layout utama admin, tambah media picker component:

```blade
{{-- resources/views/layouts/admin.blade.php --}}
@include('components.media-picker')

@push('scripts')
<script src="{{ asset('js/media-picker-helper.js') }}"></script>
@endpush
```

### 2. Single Image Input

```php
// Controller
public function edit(Product $product)
{
    $currentCoverImage = $product->getMainMedia();
    
    return view('admin.products.edit', [
        'product' => $product,
        'currentImageId' => $currentCoverImage?->id,
        'currentImageUrl' => $currentCoverImage?->getVariantUrl('thumb'),
    ]);
}
```

```blade
{{-- resources/views/admin/products/edit.blade.php --}}
<div class="form-group">
    <label>Gambar Utama Produk</label>
    <div id="cover-image-input"></div>
</div>

@push('scripts')
<script>
// Create image input
mediaPicker.createImageInput('#cover-image-input', {
    inputName: 'cover_image_id',
    placeholder: 'Klik untuk pilih gambar produk',
    currentImageId: {{ $currentImageId ?? 'null' }},
    currentImageUrl: '{{ $currentImageUrl ?? '' }}'
});
</script>
@endpush
```

### 3. Gallery Input (Multiple Images)

```blade
<div class="form-group">
    <label>Galeri Produk</label>
    <div id="gallery-input"></div>
</div>

@push('scripts')
<script>
// Create gallery input
mediaPicker.createGalleryInput('#gallery-input', {
    inputName: 'gallery_images[]',
    maxImages: 10,
    currentImages: @json($product->getMediaBySlot('gallery'))
});
</script>
@endpush
```

### 4. Media Picker Modal

```blade
{{-- Button untuk buka media picker --}}
<button type="button" 
        onclick="openMediaPicker({
            multiple: true,
            slot: 'gallery',
            onSelect: function(selectedMedia) {
                console.log('Selected media:', selectedMedia);
                // Process selected media
            }
        })"
        class="btn btn-primary">
    Pilih Media
</button>
```

## 📝 Form Processing

### 1. Handle Single Image Upload

```php
// Controller method
public function store(Request $request)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'cover_image_id' => 'nullable|exists:media_assets,id',
        // ... other fields
    ]);
    
    $product = Product::create($validated);
    
    // Attach cover image
    if ($validated['cover_image_id']) {
        $media = MediaAsset::find($validated['cover_image_id']);
        $product->attachMedia($media, 'cover');
    }
    
    return redirect()->route('admin.products.index');
}
```

### 2. Handle Multiple Images

```php
public function update(Request $request, Product $product)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'gallery_images' => 'nullable|array',
        'gallery_images.*' => 'exists:media_assets,id',
    ]);
    
    $product->update($validated);
    
    // Sync gallery images
    if (isset($validated['gallery_images'])) {
        $product->syncMediaForSlot('gallery', $validated['gallery_images']);
    } else {
        // Clear gallery if no images selected
        $product->syncMediaForSlot('gallery', []);
    }
    
    return redirect()->back();
}
```

## 🖼️ Frontend Display

### 1. Show Single Image

```blade
{{-- Product detail page --}}
@php $mainImage = $product->getMainMedia() @endphp

@if($mainImage)
    <picture>
        <source srcset="{{ $mainImage->getVariantUrl('large', 'avif') }}" type="image/avif">
        <source srcset="{{ $mainImage->getVariantUrl('large', 'webp') }}" type="image/webp">
        <img src="{{ $mainImage->getVariantUrl('large', 'jpg') }}" 
             alt="{{ $mainImage->alt_text ?? $product->name }}"
             class="w-full h-auto">
    </picture>
@else
    <div class="w-full h-64 bg-gray-200 flex items-center justify-center">
        <span class="text-gray-500">Tiada imej</span>
    </div>
@endif
```

### 2. Show Image Gallery

```blade
{{-- Product gallery --}}
@php $galleryImages = $product->getMediaBySlot('gallery') @endphp

@if($galleryImages->count() > 0)
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
        @foreach($galleryImages as $image)
            <div class="aspect-square overflow-hidden rounded-lg">
                <picture>
                    <source srcset="{{ $image->getVariantUrl('medium', 'avif') }}" type="image/avif">
                    <source srcset="{{ $image->getVariantUrl('medium', 'webp') }}" type="image/webp">
                    <img src="{{ $image->getVariantUrl('medium', 'jpg') }}" 
                         alt="{{ $image->alt_text ?? $image->title }}"
                         class="w-full h-full object-cover hover:scale-105 transition-transform cursor-pointer"
                         onclick="openLightbox('{{ $image->getVariantUrl('large') }}')">
                </picture>
            </div>
        @endforeach
    </div>
@endif
```

### 3. Responsive Images dengan Lazy Loading

```blade
<img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1 1'%3E%3C/svg%3E"
     data-src="{{ $image->getVariantUrl('medium', 'webp') }}"
     data-srcset="{{ $image->getVariantUrl('thumb', 'webp') }} 256w,
                  {{ $image->getVariantUrl('small', 'webp') }} 640w,
                  {{ $image->getVariantUrl('medium', 'webp') }} 1280w,
                  {{ $image->getVariantUrl('large', 'webp') }} 1920w"
     data-sizes="(max-width: 640px) 100vw, (max-width: 1024px) 50vw, 33vw"
     alt="{{ $image->alt_text ?? $image->title }}"
     class="lazy w-full h-auto">
```

## 🔄 API Usage

### 1. Upload Media via API

```javascript
// Upload single file
const formData = new FormData();
formData.append('file', fileInput.files[0]);
formData.append('alt_text', 'Image description');
formData.append('tags[]', 'product');
formData.append('tags[]', 'featured');

fetch('/api/media', {
    method: 'POST',
    headers: {
        'Authorization': `Bearer ${authToken}`,
        'X-CSRF-TOKEN': csrfToken,
    },
    body: formData
})
.then(response => response.json())
.then(data => {
    console.log('Upload success:', data);
});
```

### 2. Attach Media to Entity

```javascript
// Attach media to product
fetch('/api/media/attach', {
    method: 'POST',
    headers: {
        'Content-Type': 'application/json',
        'Authorization': `Bearer ${authToken}`,
        'X-CSRF-TOKEN': csrfToken,
    },
    body: JSON.stringify({
        media_ids: [123, 456],
        attachable_type: 'App\\Models\\Product',
        attachable_id: 1,
        slot: 'gallery'
    })
})
.then(response => response.json())
.then(data => {
    console.log('Attach success:', data);
});
```

## 🎛️ Artisan Commands

### 1. Rebuild Variants

```bash
# Rebuild semua variants
php artisan media:rebuild-variants

# Rebuild variants tertentu
php artisan media:rebuild-variants --variant-key=thumb --variant-key=medium

# Rebuild untuk media tertentu
php artisan media:rebuild-variants --media-id=123 --media-id=456

# Force rebuild (ganti yang sedia ada)
php artisan media:rebuild-variants --force

# Rebuild hanya yang hilang
php artisan media:rebuild-variants --missing-only
```

### 2. Cleanup Orphaned Media

```bash
# Cleanup media tidak digunakan (90 hari default)
php artisan media:cleanup-orphaned

# Custom days
php artisan media:cleanup-orphaned --days=30

# Preview sahaja
php artisan media:cleanup-orphaned --dry-run

# Force tanpa confirmation
php artisan media:cleanup-orphaned --force
```

### 3. Import Existing Media

```bash
# Import dari directory
php artisan media:import /path/to/images

# Specify user owner
php artisan media:import /path/to/images --user-id=1

# Skip duplicates
php artisan media:import /path/to/images --skip-duplicates

# Preview import
php artisan media:import /path/to/images --dry-run
```

### 4. Media Statistics

```bash
# Basic stats
php artisan media:stats

# Detailed stats
php artisan media:stats --detailed

# JSON output
php artisan media:stats --format=json
```

## 🧪 Testing

### 1. Run Tests

```bash
# Run semua media tests
php artisan test --testsuite=Feature --filter=Media

# Run specific test class
php artisan test tests/Feature/MediaLibraryTest.php

# Run dengan coverage
php artisan test --coverage-html coverage/
```

### 2. Factory Usage

```php
// Create test media
$media = MediaAsset::factory()->create([
    'title' => 'Test Image',
    'mime' => 'image/jpeg',
    'width' => 1920,
    'height' => 1080,
]);

// Create with variants
$media = MediaAsset::factory()
              ->has(MediaVariant::factory()->count(4), 'variants')
              ->create();

// Create with tags
$media = MediaAsset::factory()
              ->hasAttached(MediaTag::factory()->count(3))
              ->create();
```

## 🚨 Troubleshooting

### 1. Common Issues

**Queue Jobs Tidak Diproses:**
```bash
# Pastikan queue workers berjalan
php artisan queue:work

# Atau dengan Horizon
php artisan horizon
```

**Image Processing Gagal:**
```bash
# Pastikan GD atau ImageMagick dipasang
php -m | grep -i gd
php -m | grep -i imagick
```

**Storage Permission Issues:**
```bash
# Set correct permissions
chmod -R 755 storage/
chown -R www-data:www-data storage/
```

### 2. Performance Optimization

**Database Indexes:**
- Media assets di-index mengikut `created_at`, `mime`, `size_bytes`
- Media attachments di-index mengikut polimorfik relationships
- Full-text search pada `title`, `alt_text`, `caption`

**CDN Configuration:**
```php
// config/media.php
return [
    'cdn_url' => env('MEDIA_CDN_URL'),
    'cache_control' => 'public, max-age=31536000', // 1 year
    'variants_cache_control' => 'public, max-age=31536000',
];
```

**Lazy Loading:**
```javascript
// Implement lazy loading untuk images
const lazyImages = document.querySelectorAll('img.lazy');
const imageObserver = new IntersectionObserver((entries, observer) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            const img = entry.target;
            img.src = img.dataset.src;
            img.srcset = img.dataset.srcset;
            img.classList.remove('lazy');
            observer.unobserve(img);
        }
    });
});

lazyImages.forEach(img => imageObserver.observe(img));
```

## 📊 Monitoring

### 1. Queue Monitoring

```bash
# Monitor queue status
php artisan queue:monitor media,media-variants

# Horizon dashboard
# http://localhost:8000/horizon
```

### 2. Storage Monitoring

```bash
# Check storage usage
php artisan media:stats --detailed

# Check orphaned files
php artisan media:cleanup-orphaned --dry-run
```

### 3. Performance Metrics

- Monitor media upload rates
- Track variant generation times  
- Monitor storage usage growth
- Check for failed jobs in queue

## 🔒 Security Best Practices

1. **File Validation:** Selalu validate MIME types dan file extensions
2. **Virus Scanning:** Enable ClamAV untuk production
3. **Signed URLs:** Gunakan signed URLs untuk original files
4. **Rate Limiting:** Implement rate limiting untuk upload endpoints
5. **CSRF Protection:** Pastikan CSRF tokens untuk semua forms
6. **Authorization:** Gunakan policies untuk access control
7. **File Size Limits:** Set reasonable file size limits
8. **Storage Permissions:** Secure cloud storage dengan proper IAM policies

---

Dokumentasi ini menyediakan panduan lengkap untuk mengintegrasikan Media Library Enterprise dengan aplikasi Laravel anda. Untuk maklumat lanjut, rujuk kod sumber atau hubungi team development.