<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('media_collections', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('type')->default('general')->comment('general, campaign, product-line, etc');
            $table->boolean('is_active')->default(true);
            $table->json('settings')->nullable()->comment('Collection-specific settings');
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
            
            $table->index(['type', 'is_active']);
            $table->index(['created_by']);
        });
        
        // Pivot table untuk media collections
        Schema::create('media_collection_asset', function (Blueprint $table) {
            $table->id();
            $table->foreignId('collection_id')->constrained('media_collections')->onDelete('cascade');
            $table->foreignId('media_id')->constrained('media_assets')->onDelete('cascade');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
            
            $table->unique(['collection_id', 'media_id']);
            $table->index(['collection_id', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('media_collection_asset');
        Schema::dropIfExists('media_collections');
    }
};