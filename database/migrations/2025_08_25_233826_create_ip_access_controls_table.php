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
        if (!Schema::hasTable('ip_access_controls')) {
            Schema::create('ip_access_controls', function (Blueprint $table) {
                $table->id();
                $table->string('ip_address');
                $table->enum('type', ['whitelist', 'blacklist']);
                $table->enum('scope', ['admin', 'user', 'all'])->default('all');
                $table->string('reason')->nullable();
                $table->timestamp('expires_at')->nullable();
                $table->boolean('active')->default(true);
                $table->string('created_by')->nullable();
                $table->timestamps();

                $table->index(['ip_address', 'type', 'scope']);
                $table->index(['active', 'expires_at']);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ip_access_controls');
    }
};
