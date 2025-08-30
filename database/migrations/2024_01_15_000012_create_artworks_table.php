<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('artworks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_item_id')->constrained()->onDelete('cascade');
            $table->string('original_name');
            $table->string('disk')->default('s3');
            $table->string('path');
            $table->bigInteger('size_bytes');
            $table->string('mime_type');
            $table->string('checksum', 64);
            $table->integer('version')->default(1);
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->onDelete('set null');
            $table->enum('status', ['uploaded', 'processing', 'ready', 'rejected'])->default('uploaded');
            $table->text('rejection_reason')->nullable();
            $table->timestamps();

            $table->index(['order_item_id', 'version']);
            $table->index('checksum');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('artworks');
    }
};