<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('media_asset_tag', function (Blueprint $table) {
            $table->id();
            $table->foreignId('media_id')->constrained('media_assets')->onDelete('cascade');
            $table->foreignId('tag_id')->constrained('media_tags')->onDelete('cascade');
            $table->timestamps();
            
            // Elakkan duplicate tagging
            $table->unique(['media_id', 'tag_id']);
            
            $table->index(['tag_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('media_asset_tag');
    }
};