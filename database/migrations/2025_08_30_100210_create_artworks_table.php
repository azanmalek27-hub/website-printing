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
        Schema::create('artworks', function (Blueprint $table) {
            $table->id();
            $table->string('original_name');
            $table->string('path');
            $table->integer('size'); // in bytes
            $table->string('mime_type');
            $table->string('checksum');
            $table->string('thumbnail_path')->nullable();
            $table->json('metadata')->nullable(); // dimensions, etc
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('artworks');
    }
};
