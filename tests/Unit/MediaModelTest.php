<?php

namespace Tests\Unit;

use App\Models\MediaAsset;
use App\Models\MediaVariant;
use App\Models\MediaTag;
use App\Models\MediaAttachment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MediaModelTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function media_asset_dapat_generate_uuid_automatically()
    {
        $media = MediaAsset::factory()->make(['uuid' => null]);
        $media->save();

        $this->assertNotNull($media->uuid);
        $this->assertEquals(36, strlen($media->uuid)); // UUID length
    }

    /** @test */
    public function media_asset_relationships_berfungsi()
    {
        $user = User::factory()->create();
        $media = MediaAsset::factory()->create(['created_by' => $user->id]);

        // Creator relationship
        $this->assertInstanceOf(User::class, $media->creator);
        $this->assertEquals($user->id, $media->creator->id);

        // Variants relationship
        $variant = MediaVariant::factory()->create(['media_id' => $media->id]);
        $this->assertTrue($media->variants->contains($variant));

        // Tags relationship
        $tag = MediaTag::factory()->create();
        $media->tags()->attach($tag);
        $this->assertTrue($media->tags->contains($tag));

        // Attachments relationship
        $attachment = MediaAttachment::factory()->create(['media_id' => $media->id]);
        $this->assertTrue($media->attachments->contains($attachment));
    }

    /** @test */
    public function media_asset_helper_methods_berfungsi()
    {
        Storage::fake('s3');

        $media = MediaAsset::factory()->create([
            'storage_disk' => 's3',
            'original_path' => 'media/test.jpg',
            'size_bytes' => 1048576, // 1MB
            'width' => 1920,
            'height' => 1080,
            'mime' => 'image/jpeg',
        ]);

        // Test URL generation
        $this->assertStringContains('media/test.jpg', $media->getOriginalUrl());

        // Test size formatting
        $this->assertEquals('1 MB', $media->getSizeFormatted());

        // Test dimensions text
        $this->assertEquals('1920 × 1080 piksel', $media->getDimensionsText());

        // Test file type checks
        $this->assertTrue($media->isImage());
        $this->assertFalse($media->isVideo());
        $this->assertFalse($media->isPdf());

        // Test virus safety
        $media->update(['virus_scan_status' => 'clean']);
        $this->assertTrue($media->isVirusSafe());

        $media->update(['virus_scan_status' => 'infected']);
        $this->assertFalse($media->isVirusSafe());
    }

    /** @test */
    public function media_asset_dapat_get_variant_urls()
    {
        Storage::fake('s3');

        $media = MediaAsset::factory()->create(['storage_disk' => 's3']);
        
        $variant = MediaVariant::factory()->create([
            'media_id' => $media->id,
            'variant_key' => 'medium',
            'format' => 'webp',
            'path' => 'media/variant.webp',
        ]);

        $url = $media->getVariantUrl('medium', 'webp');
        $this->assertStringContains('media/variant.webp', $url);

        // Test non-existent variant
        $nullUrl = $media->getVariantUrl('huge', 'avif');
        $this->assertNull($nullUrl);
    }

    /** @test */
    public function media_asset_dapat_get_responsive_urls()
    {
        Storage::fake('s3');

        $media = MediaAsset::factory()->create(['storage_disk' => 's3']);

        // Create variants
        MediaVariant::factory()->create([
            'media_id' => $media->id,
            'variant_key' => 'thumb',
            'format' => 'webp',
            'width' => 256,
            'height' => 256,
        ]);

        MediaVariant::factory()->create([
            'media_id' => $media->id,
            'variant_key' => 'medium',
            'format' => 'webp',
            'width' => 1280,
            'height' => 720,
        ]);

        $responsiveUrls = $media->getResponsiveUrls();

        $this->assertArrayHasKey('webp', $responsiveUrls);
        $this->assertArrayHasKey('thumb', $responsiveUrls['webp']);
        $this->assertArrayHasKey('medium', $responsiveUrls['webp']);
        $this->assertEquals(256, $responsiveUrls['webp']['thumb']['width']);
        $this->assertEquals(1280, $responsiveUrls['webp']['medium']['width']);
    }

    /** @test */
    public function media_asset_usage_methods_berfungsi()
    {
        $media = MediaAsset::factory()->create();

        // Initially no usage
        $this->assertEquals(0, $media->getUsageCount());

        // Create attachments
        MediaAttachment::factory()->create([
            'media_id' => $media->id,
            'attachable_type' => 'App\\Models\\Product',
            'attachable_id' => 1,
            'slot' => 'cover',
        ]);

        MediaAttachment::factory()->create([
            'media_id' => $media->id,
            'attachable_type' => 'App\\Models\\Product',
            'attachable_id' => 2,
            'slot' => 'gallery',
        ]);

        $this->assertEquals(2, $media->getUsageCount());

        // Test usage details
        $usageDetails = $media->getUsageDetails();
        $this->assertArrayHasKey('App\\Models\\Product', $usageDetails);
        $this->assertEquals(2, $usageDetails['App\\Models\\Product']['count']);
    }

    /** @test */
    public function media_asset_scopes_berfungsi()
    {
        // Create test data
        MediaAsset::factory()->create(['is_active' => true, 'mime' => 'image/jpeg']);
        MediaAsset::factory()->create(['is_active' => false, 'mime' => 'image/png']);
        MediaAsset::factory()->create(['is_active' => true, 'mime' => 'video/mp4']);

        // Test active scope
        $activeMedia = MediaAsset::active()->get();
        $this->assertEquals(2, $activeMedia->count());

        // Test images scope
        $images = MediaAsset::images()->get();
        $this->assertEquals(2, $images->count());

        // Test videos scope
        $videos = MediaAsset::videos()->get();
        $this->assertEquals(1, $videos->count());
    }

    /** @test */
    public function media_asset_search_scope_berfungsi()
    {
        MediaAsset::factory()->create(['title' => 'Beautiful Landscape Photo']);
        MediaAsset::factory()->create(['title' => 'Product Image', 'alt_text' => 'Beautiful product']);
        MediaAsset::factory()->create(['title' => 'Random Document']);

        $results = MediaAsset::search('beautiful')->get();
        $this->assertEquals(2, $results->count());
    }

    /** @test */
    public function media_asset_usage_scopes_berfungsi()
    {
        $usedMedia = MediaAsset::factory()->create();
        $unusedMedia = MediaAsset::factory()->create();

        // Create attachment for used media
        MediaAttachment::factory()->create(['media_id' => $usedMedia->id]);

        $used = MediaAsset::used()->get();
        $unused = MediaAsset::unused()->get();

        $this->assertTrue($used->contains($usedMedia));
        $this->assertFalse($used->contains($unusedMedia));
        $this->assertTrue($unused->contains($unusedMedia));
        $this->assertFalse($unused->contains($usedMedia));
    }

    /** @test */
    public function media_variant_relationships_dan_methods_berfungsi()
    {
        $media = MediaAsset::factory()->create();
        $variant = MediaVariant::factory()->create([
            'media_id' => $media->id,
            'variant_key' => 'medium',
            'format' => 'webp',
            'size_bytes' => 512000, // 500KB
        ]);

        // Test relationship
        $this->assertEquals($media->id, $variant->mediaAsset->id);

        // Test helper methods
        $this->assertEquals('500 KB', $variant->getSizeFormatted());
        $this->assertEquals('Sederhana', $variant->getVariantLabel());
        $this->assertEquals('WEBP', $variant->getFormatLabel());
    }

    /** @test */
    public function media_tag_dapat_generate_slug_automatically()
    {
        $tag = MediaTag::create(['name' => 'Test Tag Name']);

        $this->assertEquals('test-tag-name', $tag->slug);

        // Test update name updates slug
        $tag->update(['name' => 'Updated Tag Name']);
        $this->assertEquals('updated-tag-name', $tag->slug);
    }

    /** @test */
    public function media_tag_usage_count_methods_berfungsi()
    {
        $tag = MediaTag::factory()->create();
        $media1 = MediaAsset::factory()->create();
        $media2 = MediaAsset::factory()->create();

        // Attach tag to media
        $tag->mediaAssets()->attach([$media1->id, $media2->id]);

        $tag->updateUsageCount();
        $this->assertEquals(2, $tag->fresh()->usage_count);
    }

    /** @test */
    public function media_attachment_helper_methods_berfungsi()
    {
        $media = MediaAsset::factory()->create(['title' => 'Test Media']);
        $attachment = MediaAttachment::factory()->create([
            'media_id' => $media->id,
            'attachable_type' => 'App\\Models\\Product',
            'attachable_id' => 123,
            'slot' => 'gallery',
        ]);

        $this->assertEquals('Galeri', $attachment->getSlotLabel());
        $this->assertEquals('Product', $attachment->getAttachableType());
    }

    /** @test */
    public function media_asset_route_model_binding_menggunakan_uuid()
    {
        $media = MediaAsset::factory()->create();

        $this->assertEquals('uuid', $media->getRouteKeyName());
    }

    /** @test */
    public function media_tag_route_model_binding_menggunakan_slug()
    {
        $tag = MediaTag::factory()->create();

        $this->assertEquals('slug', $tag->getRouteKeyName());
    }
}