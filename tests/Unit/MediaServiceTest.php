<?php

namespace Tests\Unit;

use App\Models\MediaAsset;
use App\Models\User;
use App\Services\MediaService;
use App\Services\AuditLogService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Mockery;
use Tests\TestCase;

class MediaServiceTest extends TestCase
{
    use RefreshDatabase;

    protected MediaService $mediaService;
    protected $auditLogMock;

    protected function setUp(): void
    {
        parent::setUp();

        $this->auditLogMock = Mockery::mock(AuditLogService::class);
        $this->app->instance(AuditLogService::class, $this->auditLogMock);

        $this->mediaService = new MediaService($this->auditLogMock);

        Storage::fake('testing');
    }

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    /** @test */
    public function dapat_store_media_dengan_metadata()
    {
        $user = User::factory()->create();
        $file = UploadedFile::fake()->image('test.jpg', 800, 600)->size(1024);

        $this->auditLogMock->shouldReceive('log')
                          ->with('media_uploaded', Mockery::any())
                          ->once();

        $metadata = [
            'alt_text' => 'Test alt text',
            'caption' => 'Test caption',
            'credit' => 'Test credit',
        ];

        $mediaAsset = $this->mediaService->storeMedia(
            $file,
            'Test Image',
            $metadata,
            $user->id
        );

        $this->assertInstanceOf(MediaAsset::class, $mediaAsset);
        $this->assertEquals('Test Image', $mediaAsset->title);
        $this->assertEquals('Test alt text', $mediaAsset->alt_text);
        $this->assertEquals('Test caption', $mediaAsset->caption);
        $this->assertEquals('Test credit', $mediaAsset->credit);
        $this->assertEquals($user->id, $mediaAsset->created_by);
    }

    /** @test */
    public function dapat_deduplikasi_berdasarkan_checksum()
    {
        $user = User::factory()->create();
        $file1 = UploadedFile::fake()->image('test1.jpg', 800, 600);
        
        // Create identical content file  
        $tempFile = tmpfile();
        $filePath = stream_get_meta_data($tempFile)['uri'];
        file_put_contents($filePath, $file1->getContent());
        
        $file2 = new UploadedFile($filePath, 'test2.jpg', 'image/jpeg', null, true);

        $this->auditLogMock->shouldReceive('log')->twice();

        // Store first file
        $mediaAsset1 = $this->mediaService->storeMedia($file1, 'First Image', [], $user->id);

        // Store second file (should return same asset)
        $mediaAsset2 = $this->mediaService->storeMedia($file2, 'Second Image', [], $user->id);

        $this->assertEquals($mediaAsset1->id, $mediaAsset2->id);
        $this->assertDatabaseCount('media_assets', 1);
    }

    /** @test */
    public function dapat_store_bulk_media()
    {
        $user = User::factory()->create();
        $files = [
            UploadedFile::fake()->image('image1.jpg', 600, 400),
            UploadedFile::fake()->image('image2.png', 800, 600),
            UploadedFile::fake()->create('document.pdf', 1024, 'application/pdf'),
        ];

        $this->auditLogMock->shouldReceive('log')
                          ->with('media_uploaded', Mockery::any())
                          ->times(3);

        $this->auditLogMock->shouldReceive('log')
                          ->with('bulk_upload_completed', Mockery::any())
                          ->once();

        $results = $this->mediaService->storeBulkMedia($files, [], $user->id);

        $this->assertCount(3, $results);
        $this->assertDatabaseCount('media_assets', 3);
    }

    /** @test */
    public function dapat_replace_media_file()
    {
        Storage::fake('s3');

        $user = User::factory()->create();
        $originalMedia = MediaAsset::factory()->create([
            'created_by' => $user->id,
            'storage_disk' => 's3',
            'original_filename' => 'original.jpg',
        ]);

        // Create original file
        Storage::disk('s3')->put($originalMedia->original_path, 'original content');

        $newFile = UploadedFile::fake()->image('replacement.jpg', 1024, 768);

        $this->auditLogMock->shouldReceive('log')
                          ->with('media_replaced', Mockery::any())
                          ->once();

        $updatedMedia = $this->mediaService->replaceMedia(
            $originalMedia,
            $newFile,
            'Replacing with better quality'
        );

        $this->assertEquals('replacement.jpg', $updatedMedia->original_filename);
        $this->assertDatabaseHas('media_versions', [
            'media_id' => $originalMedia->id,
            'action' => 'replaced',
            'reason' => 'Replacing with better quality',
        ]);
    }

    /** @test */
    public function dapat_rollback_ke_version_terdahulu()
    {
        Storage::fake('s3');

        $user = User::factory()->create();
        $media = MediaAsset::factory()->create([
            'created_by' => $user->id,
            'storage_disk' => 's3',
        ]);

        // Create version history dengan old file
        $oldPath = 'media/2023/01/old-uuid/old-file.jpg';
        $version = $media->versions()->create([
            'version_number' => 2,
            'action' => 'replaced',
            'original_path' => $oldPath,
            'metadata_snapshot' => [
                'original_filename' => 'old-file.jpg',
                'title' => 'Old Title',
            ],
            'changed_by' => $user->id,
        ]);

        // Create old file
        Storage::disk('s3')->put($oldPath, 'old content');

        $this->auditLogMock->shouldReceive('log')
                          ->with('media_rollback', Mockery::any())
                          ->once();

        $rolledBackMedia = $this->mediaService->rollbackToVersion($media, 2);

        $this->assertEquals($oldPath, $rolledBackMedia->original_path);
        $this->assertDatabaseHas('media_versions', [
            'media_id' => $media->id,
            'action' => 'restored',
        ]);
    }

    /** @test */
    public function dapat_attach_media_ke_entity()
    {
        $media = MediaAsset::factory()->create();
        $entity = new class {
            public $id = 123;
        };

        $this->auditLogMock->shouldReceive('log')
                          ->with('media_attached', Mockery::any())
                          ->once();

        $attachment = $this->mediaService->attachToEntity(
            $media,
            $entity,
            'cover',
            0,
            ['custom_data' => 'test']
        );

        $this->assertDatabaseHas('media_attachments', [
            'media_id' => $media->id,
            'attachable_type' => get_class($entity),
            'attachable_id' => 123,
            'slot' => 'cover',
            'sort_order' => 0,
        ]);
    }

    /** @test */
    public function dapat_detach_media_dari_entity()
    {
        $media = MediaAsset::factory()->create();
        $entity = new class {
            public $id = 123;
        };

        // Create attachment first
        $attachment = $media->attachments()->create([
            'attachable_type' => get_class($entity),
            'attachable_id' => 123,
            'slot' => 'cover',
        ]);

        $this->auditLogMock->shouldReceive('log')
                          ->with('media_detached', Mockery::any())
                          ->once();

        $detachedCount = $this->mediaService->detachFromEntity($media, $entity, 'cover');

        $this->assertEquals(1, $detachedCount);
        $this->assertDatabaseMissing('media_attachments', [
            'id' => $attachment->id,
        ]);
    }

    /** @test */
    public function dapat_delete_media_unused()
    {
        $media = MediaAsset::factory()->create();

        $this->auditLogMock->shouldReceive('log')
                          ->with('media_deleted', Mockery::any())
                          ->once();

        $deleted = $this->mediaService->deleteMedia($media);

        $this->assertTrue($deleted);
        $this->assertSoftDeleted('media_assets', ['id' => $media->id]);
    }

    /** @test */
    public function tidak_dapat_delete_media_yang_digunakan()
    {
        $media = MediaAsset::factory()->create();

        // Create attachment
        $media->attachments()->create([
            'attachable_type' => 'App\\Models\\Product',
            'attachable_id' => 1,
            'slot' => 'cover',
        ]);

        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Media ini sedang digunakan');

        $this->mediaService->deleteMedia($media);
    }

    /** @test */
    public function dapat_force_delete_media_yang_digunakan()
    {
        $media = MediaAsset::factory()->create();

        // Create attachment
        $attachment = $media->attachments()->create([
            'attachable_type' => 'App\\Models\\Product',
            'attachable_id' => 1,
            'slot' => 'cover',
        ]);

        $this->auditLogMock->shouldReceive('log')
                          ->with('media_deleted', Mockery::any())
                          ->once();

        $deleted = $this->mediaService->deleteMedia($media, true);

        $this->assertTrue($deleted);
        $this->assertSoftDeleted('media_assets', ['id' => $media->id]);
        $this->assertDatabaseMissing('media_attachments', ['id' => $attachment->id]);
    }

    /** @test */
    public function validate_file_type_tidak_dibenarkan()
    {
        $file = UploadedFile::fake()->create('malicious.exe', 1024, 'application/x-msdownload');

        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Jenis fail tidak dibenarkan');

        $this->mediaService->storeMedia($file, 'Test', [], 1);
    }

    /** @test */
    public function validate_file_size_terlalu_besar()
    {
        $file = UploadedFile::fake()->create('huge.jpg', 60 * 1024 * 1024); // 60MB

        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Saiz fail terlalu besar');

        $this->mediaService->storeMedia($file, 'Test', [], 1);
    }

    /** @test */
    public function validate_file_tidak_sah()
    {
        $file = UploadedFile::fake()->create('invalid.jpg', 1024);
        // Make file invalid
        $file->error = UPLOAD_ERR_PARTIAL;

        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Fail yang dimuat naik tidak sah');

        $this->mediaService->storeMedia($file, 'Test', [], 1);
    }
}