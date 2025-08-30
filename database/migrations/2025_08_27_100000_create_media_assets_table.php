<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('media_assets', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique()->index();
            $table->string('title');
            $table->string('original_filename');
            $table->string('ext', 10);
            $table->string('mime', 100);
            $table->unsignedBigInteger('size_bytes');
            $table->unsignedInteger('width')->nullable();
            $table->unsignedInteger('height')->nullable();
            $table->string('checksum_sha256', 64)->index();
            $table->string('storage_disk', 50)->default('s3');
            $table->string('storage_dir');
            $table->string('original_path');
            $table->text('alt_text')->nullable();
            $table->text('caption')->nullable();
            $table->string('credit')->nullable();
            $table->string('licence')->nullable();
            $table->string('source_url')->nullable();
            $table->decimal('focal_x', 5, 2)->nullable()->comment('Focal point X (0-100)');
            $table->decimal('focal_y', 5, 2)->nullable()->comment('Focal point Y (0-100)');
            $table->json('dominant_colors')->nullable();
            $table->json('exif_data')->nullable();
            $table->boolean('is_active')->default(true);
            $table->string('virus_scan_status')->default('pending'); // pending, clean, infected
            $table->timestamp('virus_scanned_at')->nullable();
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
            $table->softDeletes();
            
            // Indeks untuk prestasi
            $table->index(['created_at', 'is_active']);
            $table->index(['storage_disk', 'storage_dir']);
            $table->index(['mime', 'is_active']);
            $table->index(['size_bytes']);
            $table->index(['created_by']);
            
            // Indeks untuk carian (SQLite doesn't support fulltext)
            $table->index(['title']);
            $table->index(['alt_text']);
            $table->index(['caption']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('media_assets');
    }
};