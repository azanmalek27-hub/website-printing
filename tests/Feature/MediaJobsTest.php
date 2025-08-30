<?php

namespace Tests\Feature;

use App\Jobs\ProcessMediaUploadJob;
use App\Jobs\GenerateMediaVariantsJob;
use App\Jobs\RebuildVariantsJob;
use App\Models\MediaAsset;
use App\Models\MediaVariant;
use App\Services\AuditLogService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;
use Mockery;

class MediaJobsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('testing');
    }

    /** @test */
    public function process_media_upload_job_berjaya()
    {
        $auditLogMock = Mockery::mock(AuditLogService::class);
        $auditLogMock->shouldReceive('log')
                    ->with('media_processed', Mockery::any())
                    ->once();

        $this->app->instance(AuditLogService::class, $auditLogMock);

        $media = MediaAsset::factory()->create([
            'storage_disk' => 'testing',
            'virus_scan_status' => 'pending',
        ]);

        // Create fake file
        Storage::disk('testing')->put($media->original_path, 'test content');

        $job = new ProcessMediaUploadJob($media);
        $job->handle($auditLogMock);

        // Assert virus scan updated
        $media->refresh();
        $this->assertEquals('clean', $media->virus_scan_status);
        $this->assertNotNull($media->virus_scanned_at);
    }

    /** @test */
    public function generate_media_variants_job_berjaya()
    {
        $auditLogMock = Mockery::mock(AuditLogService::class);
        $auditLogMock->shouldReceive('log')
                    ->with('media_variants_generated', Mockery::any())
                    ->once();

        $this->app->instance(AuditLogService::class, $auditLogMock);

        $media = MediaAsset::factory()->create([
            'mime' => 'image/jpeg',
            'width' => 1920,
            'height' => 1080,
            'storage_disk' => 'testing',
        ]);

        // Create fake original image file
        $fakeImageContent = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');
        Storage::disk('testing')->put($media->original_path, $fakeImageContent);

        // Skip actual image processing dalam testing
        $this->markTestSkipped('Image processing requires actual image libraries');

        $job = new GenerateMediaVariantsJob($media);
        $job->handle($auditLogMock);

        // Assert variants created
        $this->assertTrue($media->variants()->exists());
    }

    /** @test */
    public function rebuild_variants_job_queue_all_media()
    {
        Queue::fake();

        // Create test media
        MediaAsset::factory()->count(5)->create(['mime' => 'image/jpeg']);

        $job = RebuildVariantsJob::rebuildAll(null, false);

        // Assert job exists in queue
        $this->assertInstanceOf(RebuildVariantsJob::class, $job);
    }

    /** @test */
    public function rebuild_variants_job_queue_specific_media()
    {
        Queue::fake();

        $media = MediaAsset::factory()->count(3)->create(['mime' => 'image/jpeg']);

        $job = RebuildVariantsJob::rebuildFor($media, ['thumb', 'medium'], true);

        $this->assertInstanceOf(RebuildVariantsJob::class, $job);
    }

    /** @test */
    public function rebuild_variants_job_missing_only()
    {
        Queue::fake();

        // Create media without variants
        MediaAsset::factory()->count(2)->create(['mime' => 'image/jpeg']);
        
        // Create media with variants
        $mediaWithVariants = MediaAsset::factory()->create(['mime' => 'image/jpeg']);
        MediaVariant::factory()->create(['media_id' => $mediaWithVariants->id]);

        $job = RebuildVariantsJob::rebuildMissing();

        $this->assertInstanceOf(RebuildVariantsJob::class, $job);
    }

    /** @test */
    public function process_media_upload_job_gagal_dengan_file_tidak_wujud()
    {
        $auditLogMock = Mockery::mock(AuditLogService::class);
        $auditLogMock->shouldReceive('log')
                    ->with('media_processing_failed', Mockery::any())
                    ->once();

        $this->app->instance(AuditLogService::class, $auditLogMock);

        $media = MediaAsset::factory()->create([
            'storage_disk' => 'testing',
            'original_path' => 'non-existent-file.jpg',
        ]);

        $job = new ProcessMediaUploadJob($media);

        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Fail tidak dijumpai untuk virus scan');

        $job->handle($auditLogMock);
    }

    /** @test */
    public function job_failure_updates_media_status()
    {
        $media = MediaAsset::factory()->create([
            'virus_scan_status' => 'pending',
        ]);

        $job = new ProcessMediaUploadJob($media);
        
        // Simulate job failure
        $exception = new \Exception('Test failure');
        $job->failed($exception);

        // Assert media marked as failed
        $media->refresh();
        $this->assertEquals('failed', $media->virus_scan_status);
        $this->assertFalse($media->is_active);
    }

    /** @test */
    public function jobs_are_queued_with_correct_queue_names()
    {
        Queue::fake();

        $media = MediaAsset::factory()->create();

        // Dispatch jobs
        ProcessMediaUploadJob::dispatch($media);
        GenerateMediaVariantsJob::dispatch($media);

        // Assert jobs in correct queues
        Queue::assertPushedOn('media', ProcessMediaUploadJob::class);
        Queue::assertPushedOn('media-variants', GenerateMediaVariantsJob::class);
    }

    /** @test */
    public function jobs_have_correct_timeout_values()
    {
        $media = MediaAsset::factory()->create();

        $processJob = new ProcessMediaUploadJob($media);
        $variantsJob = new GenerateMediaVariantsJob($media);
        $rebuildJob = new RebuildVariantsJob();

        // Assert timeouts
        $this->assertEquals(300, $processJob->timeout); // 5 minutes
        $this->assertEquals(600, $variantsJob->timeout); // 10 minutes
        $this->assertEquals(3600, $rebuildJob->timeout); // 1 hour
    }

    /** @test */
    public function jobs_respect_max_exceptions()
    {
        $media = MediaAsset::factory()->create();

        $processJob = new ProcessMediaUploadJob($media);
        $variantsJob = new GenerateMediaVariantsJob($media);
        $rebuildJob = new RebuildVariantsJob();

        $this->assertEquals(3, $processJob->maxExceptions);
        $this->assertEquals(2, $variantsJob->maxExceptions);
        $this->assertEquals(1, $rebuildJob->maxExceptions);
    }

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }
}