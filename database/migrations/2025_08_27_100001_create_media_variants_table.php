<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('media_variants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('media_id')->constrained('media_assets')->onDelete('cascade');
            $table->string('variant_key', 20); // thumb, small, medium, large
            $table->string('format', 10); // jpg, webp, avif
            $table->unsignedInteger('width');
            $table->unsignedInteger('height');
            $table->string('path');
            $table->unsignedBigInteger('size_bytes');
            $table->integer('quality')->nullable();
            $table->timestamps();
            
            // Setiap media boleh ada satu varian untuk setiap kombinasi variant_key + format
            $table->unique(['media_id', 'variant_key', 'format']);
            
            // Indeks untuk carian pantas
            $table->index(['media_id', 'variant_key']);
            $table->index(['format']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('media_variants');
    }
};