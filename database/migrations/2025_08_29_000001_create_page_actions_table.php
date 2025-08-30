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
        Schema::create('page_actions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('page_id')->constrained('page_status')->onDelete('cascade');
            $table->string('action'); // activate|block|maintenance|construction|archive
            $table->foreignId('performed_by')->nullable()->constrained('users')->onDelete('set null');
            $table->text('notes')->nullable();
            $table->json('previous_data')->nullable(); // Store previous status data for audit
            $table->json('new_data')->nullable(); // Store new status data for audit
            $table->timestamps();
            
            $table->index(['page_id', 'created_at']);
            $table->index(['performed_by', 'created_at']);
            $table->index('action');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('page_actions');
    }
};