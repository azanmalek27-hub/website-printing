<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('artwork_files', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_item_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('original_name');
            $table->string('file_path');
            $table->string('file_type');
            $table->string('mime_type');
            $table->bigInteger('file_size'); // in bytes
            $table->json('dimensions')->nullable(); // width, height, dpi
            $table->enum('status', ['pending', 'approved', 'rejected', 'revision_needed'])->default('pending');
            $table->text('admin_notes')->nullable();
            $table->text('revision_notes')->nullable();
            $table->boolean('is_print_ready')->default(false);
            $table->string('thumbnail_path')->nullable();
            $table->string('preview_path')->nullable();
            $table->json('metadata')->nullable(); // colors, layers, etc
            $table->timestamps();
            
            $table->index(['user_id', 'status']);
            $table->index('order_item_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('artwork_files');
    }
};
