<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\MediaAsset;
use App\Models\MediaTag;
use App\Models\MediaAttachment;
use App\Services\MediaService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class MediaLibraryTest extends TestCase
{
    use RefreshDatabase;

    protected User $adminUser;
    protected User $regularUser;

    protected function setUp(): void
    {
        parent::setUp();

        // Setup test users
        $this->adminUser = User::factory()->create();
        $this->adminUser->assignRole('admin');

        $this->regularUser = User::factory()->create();
        $this->regularUser->assignRole('customer');

        // Mock storage
        Storage::fake('testing');
    }

    /** @test */
    public function admin_dapat_mengakses_halaman_media_library()
    {
        $response = $this->actingAs($this->adminUser)
                        ->get(route('admin.media.index'));

        $response->assertStatus(200);
        $response->assertViewIs('admin.media.index');
    }

    /** @test */
    public function customer_tidak_dapat_mengakses_halaman_media_library()
    {
        $response = $this->actingAs($this->regularUser)
                        ->get(route('admin.media.index'));

        $response->assertStatus(403);
    }

    /** @test */
    public function dapat_upload_gambar_single()
    {
        Storage::fake('s3');

        $file = UploadedFile::fake()->image('test-image.jpg', 1920, 1080)->size(2048);

        $response = $this->actingAs($this->adminUser)
                        ->post(route('admin.media.store'), [
                            'files' => [$file],
                            'alt_text' => 'Test image alt text',
                            'caption' => 'Test caption',
                            'tags' => ['test', 'upload'],
                        ]);

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'success',
            'message',
            'media' => [
                'id',
                'uuid',
                'title',
                'thumbnail_url',
            ]
        ]);

        // Assert database
        $this->assertDatabaseHas('media_assets', [
            'original_filename' => 'test-image.jpg',
            'alt_text' => 'Test image alt text',
            'caption' => 'Test caption',
            'created_by' => $this->adminUser->id,
        ]);

        // Assert tags dibuat
        $this->assertDatabaseHas('media_tags', ['name' => 'test']);
        $this->assertDatabaseHas('media_tags', ['name' => 'upload']);

        // Assert file di storage
        $media = MediaAsset::where('original_filename', 'test-image.jpg')->first();
        Storage::disk('s3')->assertExists($media->original_path);
    }

    /** @test */
    public function dapat_upload_multiple_files()
    {
        Storage::fake('s3');

        $files = [
            UploadedFile::fake()->image('image1.jpg', 800, 600)->size(1024),
            UploadedFile::fake()->image('image2.png', 1200, 800)->size(1536),
            UploadedFile::fake()->create('document.pdf', 2048, 'application/pdf'),
        ];

        $response = $this->actingAs($this->adminUser)
                        ->post(route('admin.media.store'), [
                            'files' => $files,
                            'tags' => ['bulk-upload'],
                        ]);

        $response->assertStatus(200);
        $response->assertJson(['success' => true]);

        // Assert semua files di database
        $this->assertDatabaseCount('media_assets', 3);

        // Assert files di storage
        $media = MediaAsset::all();
        foreach ($media as $m) {
            Storage::disk('s3')->assertExists($m->original_path);
        }
    }

    /** @test */
    public function reject_file_type_tidak_dibenarkan()
    {
        $file = UploadedFile::fake()->create('malicious.exe', 1024, 'application/x-msdownload');

        $response = $this->actingAs($this->adminUser)
                        ->post(route('admin.media.store'), [
                            'files' => [$file],
                        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors('files.0');
    }

    /** @test */
    public function reject_file_terlalu_besar()
    {
        $file = UploadedFile::fake()->image('huge-image.jpg')
                                   ->size(60 * 1024); // 60MB

        $response = $this->actingAs($this->adminUser)
                        ->post(route('admin.media.store'), [
                            'files' => [$file],
                        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors('files.0');
    }

    /** @test */
    public function dapat_update_metadata_media()
    {
        $media = MediaAsset::factory()->create([
            'created_by' => $this->adminUser->id,
        ]);

        $response = $this->actingAs($this->adminUser)
                        ->put(route('admin.media.update', $media), [
                            'title' => 'Updated Title',
                            'alt_text' => 'Updated alt text',
                            'caption' => 'Updated caption',
                            'focal_x' => 50.5,
                            'focal_y' => 30.2,
                            'tags' => ['updated', 'metadata'],
                        ]);

        $response->assertStatus(200);
        $response->assertJson(['success' => true]);

        // Assert database updated
        $media->refresh();
        $this->assertEquals('Updated Title', $media->title);
        $this->assertEquals('Updated alt text', $media->alt_text);
        $this->assertEquals('Updated caption', $media->caption);
        $this->assertEquals(50.5, $media->focal_x);
        $this->assertEquals(30.2, $media->focal_y);

        // Assert tags
        $this->assertTrue($media->tags->contains('name', 'updated'));
        $this->assertTrue($media->tags->contains('name', 'metadata'));
    }

    /** @test */
    public function dapat_delete_media_tidak_digunakan()
    {
        Storage::fake('s3');
        
        $media = MediaAsset::factory()->create([
            'created_by' => $this->adminUser->id,
            'storage_disk' => 's3',
        ]);

        // Create fake file
        Storage::disk('s3')->put($media->original_path, 'fake content');

        $response = $this->actingAs($this->adminUser)
                        ->delete(route('admin.media.destroy', $media));

        $response->assertStatus(200);
        $response->assertJson(['success' => true]);

        // Assert soft deleted
        $this->assertSoftDeleted('media_assets', ['id' => $media->id]);
    }

    /** @test */
    public function tidak_dapat_delete_media_yang_digunakan()
    {
        $media = MediaAsset::factory()->create([
            'created_by' => $this->adminUser->id,
        ]);

        // Create attachment (media sedang digunakan)
        MediaAttachment::factory()->create([
            'media_id' => $media->id,
            'attachable_type' => 'App\\Models\\Product',
            'attachable_id' => 1,
        ]);

        $response = $this->actingAs($this->adminUser)
                        ->delete(route('admin.media.destroy', $media));

        $response->assertStatus(422);
        $response->assertJson(['success' => false]);

        // Assert NOT deleted
        $this->assertDatabaseHas('media_assets', ['id' => $media->id]);
    }

    /** @test */
    public function dapat_replace_media_file()
    {
        Storage::fake('s3');

        $media = MediaAsset::factory()->create([
            'created_by' => $this->adminUser->id,
            'storage_disk' => 's3',
        ]);

        // Create original file
        Storage::disk('s3')->put($media->original_path, 'original content');

        $newFile = UploadedFile::fake()->image('replacement.jpg', 1024, 768);

        $response = $this->actingAs($this->adminUser)
                        ->post(route('admin.media.replace', $media), [
                            'file' => $newFile,
                            'reason' => 'Replacing with better quality image',
                        ]);

        $response->assertStatus(200);
        $response->assertJson(['success' => true]);

        // Assert media updated
        $media->refresh();
        $this->assertEquals('replacement.jpg', $media->original_filename);

        // Assert version created
        $this->assertDatabaseHas('media_versions', [
            'media_id' => $media->id,
            'action' => 'replaced',
            'reason' => 'Replacing with better quality image',
        ]);
    }

    /** @test */
    public function dapat_attach_media_ke_entity()
    {
        $media = MediaAsset::factory()->create();

        $response = $this->actingAs($this->adminUser)
                        ->postJson('/api/media/attach', [
                            'media_ids' => [$media->id],
                            'attachable_type' => 'App\\Models\\Product',
                            'attachable_id' => 1,
                            'slot' => 'gallery',
                        ]);

        $response->assertStatus(200);
        $response->assertJson(['success' => true]);

        // Assert attachment created
        $this->assertDatabaseHas('media_attachments', [
            'media_id' => $media->id,
            'attachable_type' => 'App\\Models\\Product',
            'attachable_id' => 1,
            'slot' => 'gallery',
        ]);
    }

    /** @test */
    public function dapat_detach_media_dari_entity()
    {
        $media = MediaAsset::factory()->create();
        
        // Create attachment first
        MediaAttachment::factory()->create([
            'media_id' => $media->id,
            'attachable_type' => 'App\\Models\\Product',
            'attachable_id' => 1,
            'slot' => 'cover',
        ]);

        $response = $this->actingAs($this->adminUser)
                        ->postJson('/api/media/detach', [
                            'media_id' => $media->id,
                            'attachable_type' => 'App\\Models\\Product',
                            'attachable_id' => 1,
                            'slot' => 'cover',
                        ]);

        $response->assertStatus(200);
        $response->assertJson(['success' => true]);

        // Assert attachment removed
        $this->assertDatabaseMissing('media_attachments', [
            'media_id' => $media->id,
            'attachable_type' => 'App\\Models\\Product',
            'attachable_id' => 1,
            'slot' => 'cover',
        ]);
    }

    /** @test */
    public function dapat_search_media_dengan_filter()
    {
        // Create test media
        $media1 = MediaAsset::factory()->create([
            'title' => 'Beautiful Landscape',
            'mime' => 'image/jpeg',
        ]);

        $media2 = MediaAsset::factory()->create([
            'title' => 'Product Photo',
            'mime' => 'image/png',
        ]);

        $media3 = MediaAsset::factory()->create([
            'title' => 'User Manual',
            'mime' => 'application/pdf',
        ]);

        // Create tags
        $tag1 = MediaTag::factory()->create(['name' => 'nature', 'slug' => 'nature']);
        $tag2 = MediaTag::factory()->create(['name' => 'product', 'slug' => 'product']);

        $media1->tags()->attach($tag1);
        $media2->tags()->attach($tag2);

        // Test search by title
        $response = $this->actingAs($this->adminUser)
                        ->get(route('admin.media.index', ['search' => 'landscape']));

        $response->assertStatus(200);
        $response->assertViewHas('mediaAssets');

        // Test filter by type
        $response = $this->actingAs($this->adminUser)
                        ->get(route('admin.media.index', ['type' => 'documents']));

        $response->assertStatus(200);

        // Test filter by tag
        $response = $this->actingAs($this->adminUser)
                        ->get(route('admin.media.index', ['tag' => 'nature']));

        $response->assertStatus(200);
    }

    /** @test */
    public function dapat_manage_tags()
    {
        // Create tag
        $response = $this->actingAs($this->adminUser)
                        ->postJson(route('admin.media.tags.store'), [
                            'name' => 'Test Tag',
                            'description' => 'Tag untuk testing',
                            'color' => '#3B82F6',
                        ]);

        $response->assertStatus(201);
        $response->assertJson(['success' => true]);

        $this->assertDatabaseHas('media_tags', [
            'name' => 'Test Tag',
            'slug' => 'test-tag',
            'color' => '#3B82F6',
        ]);

        // Update tag
        $tag = MediaTag::where('name', 'Test Tag')->first();

        $response = $this->actingAs($this->adminUser)
                        ->putJson(route('admin.media.tags.update', $tag), [
                            'name' => 'Updated Tag',
                            'description' => 'Updated description',
                        ]);

        $response->assertStatus(200);

        $tag->refresh();
        $this->assertEquals('Updated Tag', $tag->name);

        // Delete tag
        $response = $this->actingAs($this->adminUser)
                        ->deleteJson(route('admin.media.tags.destroy', $tag));

        $response->assertStatus(200);

        $this->assertSoftDeleted('media_tags', ['id' => $tag->id]);
    }

    /** @test */
    public function dapat_rollback_media_version()
    {
        Storage::fake('s3');

        $media = MediaAsset::factory()->create([
            'created_by' => $this->adminUser->id,
            'storage_disk' => 's3',
            'original_filename' => 'current.jpg',
        ]);

        // Create version history
        $version = $media->versions()->create([
            'version_number' => 2,
            'action' => 'replaced',
            'original_path' => 'media/2023/01/uuid/old-version.jpg',
            'metadata_snapshot' => [
                'original_filename' => 'old-version.jpg',
                'title' => 'Old Title',
            ],
            'reason' => 'Previous version',
            'changed_by' => $this->adminUser->id,
        ]);

        // Create old version file
        Storage::disk('s3')->put('media/2023/01/uuid/old-version.jpg', 'old file content');

        $response = $this->actingAs($this->adminUser)
                        ->postJson(route('admin.media.rollback', $media), [
                            'version_number' => 2,
                        ]);

        $response->assertStatus(200);
        $response->assertJson(['success' => true]);

        // Assert new version created for rollback
        $this->assertDatabaseHas('media_versions', [
            'media_id' => $media->id,
            'action' => 'restored',
        ]);
    }

    /** @test */
    public function media_picker_api_berfungsi()
    {
        MediaAsset::factory()->count(5)->create();

        $response = $this->actingAs($this->adminUser)
                        ->getJson('/api/media');

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'success',
            'data' => [
                '*' => [
                    'id',
                    'uuid',
                    'title',
                    'original_filename',
                    'mime',
                    'size_bytes',
                    'width',
                    'height',
                    'created_at',
                ]
            ],
            'meta' => [
                'current_page',
                'last_page',
                'per_page',
                'total',
            ]
        ]);
    }

    /** @test */
    public function admin_can_delete_media_via_ajax()
    {
        Storage::fake('media');
        
        $media = MediaAsset::factory()->create([
            'created_by' => $this->adminUser->id,
            'title' => 'Test Media for Deletion',
            'path' => 'media/2025/08/test-delete.jpg',
            'disk' => 'media'
        ]);

        // Create fake file
        Storage::disk('media')->put($media->path, 'fake content');

        $response = $this->actingAs($this->adminUser)
                         ->deleteJson(route('admin.media.destroy', $media), [], [
                             'X-CSRF-TOKEN' => csrf_token(),
                             'Accept' => 'application/json',
                         ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'message' => 'Media berjaya dipadam'
        ]);

        // Verify media is soft deleted
        $this->assertSoftDeleted($media);
        
        // Verify file is deleted from storage
        Storage::disk('media')->assertMissing($media->path);
    }

    /** @test */
    public function delete_request_without_csrf_returns_419()
    {
        $media = MediaAsset::factory()->create([
            'created_by' => $this->adminUser->id,
        ]);

        $response = $this->actingAs($this->adminUser)
                         ->delete(route('admin.media.destroy', $media), [], [
                             'Accept' => 'application/json'
                         ]);

        $response->assertStatus(419); // CSRF token mismatch
        
        // Media should still exist
        $this->assertDatabaseHas('media_assets', [
            'id' => $media->id,
            'deleted_at' => null
        ]);
    }

    /** @test */
    public function unauthorized_user_gets_403_when_deleting_media()
    {
        // Create user with auditor role (cannot delete)
        $auditor = User::factory()->create();
        $auditor->assignRole('auditor');
        
        $media = MediaAsset::factory()->create([
            'title' => 'Protected Media'
        ]);

        $response = $this->actingAs($auditor)
                         ->deleteJson(route('admin.media.destroy', $media));

        $response->assertStatus(403);
        
        // Media should still exist
        $this->assertDatabaseHas('media_assets', [
            'id' => $media->id,
            'deleted_at' => null
        ]);
    }

    /** @test */
    public function media_index_contains_proper_button_markup()
    {
        $media = MediaAsset::factory()->create([
            'created_by' => $this->adminUser->id,
            'title' => 'Test Button Media'
        ]);

        $response = $this->actingAs($this->adminUser)
                         ->get(route('admin.media.index'));

        $response->assertStatus(200);
        
        // Check for proper button markup
        $response->assertSee('data-action="edit"', false);
        $response->assertSee('data-action="delete"', false);
        $response->assertSee('data-media-id="' . $media->id . '"', false);
        
        // Check for CSS classes that ensure clickability
        $response->assertSee('media-actions');
        $response->assertSee('pointer-events: auto');
        $response->assertSee('z-index: 20');
        
        // Check for fallback forms
        $response->assertSee('<noscript>', false);
        $response->assertSee('delete-form');
    }

    /** @test */
    public function javascript_configuration_is_present_in_view()
    {
        $response = $this->actingAs($this->adminUser)
                         ->get(route('admin.media.index'));

        $response->assertStatus(200);
        
        // Check for JavaScript configuration
        $response->assertSee('window.MediaLibrary');
        $response->assertSee('editMedia(mediaId)');
        $response->assertSee('deleteMedia(mediaId, mediaTitle)');
        $response->assertSee('csrf-token');
        
        // Check route configurations
        $response->assertSee('admin.media.edit');
        $response->assertSee('admin.media.destroy');
        $response->assertSee('admin.media.bulk-delete');
    }

    /** @test */
    public function bulk_delete_works_correctly()
    {
        Storage::fake('media');
        
        // Create multiple media assets
        $media1 = MediaAsset::factory()->create([
            'created_by' => $this->adminUser->id,
            'path' => 'media/2025/08/bulk1.jpg',
            'disk' => 'media'
        ]);
        $media2 = MediaAsset::factory()->create([
            'created_by' => $this->adminUser->id,
            'path' => 'media/2025/08/bulk2.jpg',
            'disk' => 'media'
        ]);
        $media3 = MediaAsset::factory()->create([
            'created_by' => $this->adminUser->id,
            'path' => 'media/2025/08/bulk3.jpg',
            'disk' => 'media'
        ]);

        // Create fake files
        Storage::disk('media')->put($media1->path, 'content 1');
        Storage::disk('media')->put($media2->path, 'content 2');
        Storage::disk('media')->put($media3->path, 'content 3');

        $response = $this->actingAs($this->adminUser)
                         ->deleteJson(route('admin.media.bulk-delete'), [
                             'media_ids' => [$media1->id, $media2->id, $media3->id]
                         ]);

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'success',
            'message',
            'deleted_count',
            'errors'
        ]);

        // Verify all media are soft deleted
        $this->assertSoftDeleted($media1);
        $this->assertSoftDeleted($media2);
        $this->assertSoftDeleted($media3);
        
        // Verify files are deleted from storage
        Storage::disk('media')->assertMissing($media1->path);
        Storage::disk('media')->assertMissing($media2->path);
        Storage::disk('media')->assertMissing($media3->path);
    }

    /** @test */
    public function edit_button_navigates_to_correct_route()
    {
        $media = MediaAsset::factory()->create([
            'created_by' => $this->adminUser->id,
            'title' => 'Editable Media'
        ]);

        $response = $this->actingAs($this->adminUser)
                         ->get(route('admin.media.edit', $media));

        $response->assertStatus(200);
        $response->assertViewIs('admin.media.edit');
        $response->assertViewHas('mediaAsset', $media);
    }

    /** @test */
    public function media_delete_handles_missing_physical_files_gracefully()
    {
        Storage::fake('media');
        
        $media = MediaAsset::factory()->create([
            'created_by' => $this->adminUser->id,
            'path' => 'media/2025/08/missing-file.jpg',
            'disk' => 'media'
        ]);

        // Don't create the physical file to simulate missing file scenario

        $response = $this->actingAs($this->adminUser)
                         ->deleteJson(route('admin.media.destroy', $media));

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'message' => 'Media berjaya dipadam'
        ]);

        // Media should still be soft deleted even if file is missing
        $this->assertSoftDeleted($media);
    }
}