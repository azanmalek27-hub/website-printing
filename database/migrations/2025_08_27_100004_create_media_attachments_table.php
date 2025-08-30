<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('media_attachments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('media_id')->constrained('media_assets')->onDelete('cascade');
            $table->string('attachable_type'); // App\Models\Product, App\Models\BlogPost, dll
            $table->unsignedBigInteger('attachable_id');
            $table->string('slot', 50)->comment('cover, gallery, hero, thumbnail, banner, etc');
            $table->unsignedInteger('sort_order')->default(0);
            $table->json('meta')->nullable()->comment('Extra metadata untuk slot tertentu');
            $table->timestamps();
            
            // Indeks polimorfik
            $table->index(['attachable_type', 'attachable_id']);
            $table->index(['attachable_type', 'attachable_id', 'slot']);
            
            // Indeks untuk media usage tracking
            $table->index(['media_id']);
            
            // Untuk sorting dalam slot yang sama
            $table->index(['attachable_type', 'attachable_id', 'slot', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('media_attachments');
    }
};