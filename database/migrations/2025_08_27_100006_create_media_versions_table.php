<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('media_versions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('media_id')->constrained('media_assets')->onDelete('cascade');
            $table->unsignedInteger('version_number');
            $table->string('action')->comment('created, replaced, metadata_updated');
            $table->string('original_path')->comment('Path ke fail versi terdahulu');
            $table->json('metadata_snapshot')->nullable()->comment('Snapshot metadata sebelum perubahan');
            $table->json('changes')->nullable()->comment('Apa yang berubah');
            $table->string('reason')->nullable()->comment('Sebab perubahan');
            $table->foreignId('changed_by')->constrained('users');
            $table->timestamps();
            
            // Setiap media asset boleh ada beberapa versi
            $table->index(['media_id', 'version_number']);
            $table->index(['media_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('media_versions');
    }
};