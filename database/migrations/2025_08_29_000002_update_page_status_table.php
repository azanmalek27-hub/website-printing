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
        Schema::table('page_status', function (Blueprint $table) {
            // Add is_managed column to track managed pages
            $table->boolean('is_managed')->default(false)->after('status');
            
            // Update status enum to include 'archived'
            $table->enum('status', ['active', 'blocked', 'maintenance', 'construction', 'archived'])
                  ->default('active')
                  ->change();
            
            // Add indexes for better performance
            $table->index('is_managed');
            $table->index(['status', 'is_managed']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('page_status', function (Blueprint $table) {
            $table->dropIndex(['page_status_is_managed_index']);
            $table->dropIndex(['page_status_status_is_managed_index']);
            $table->dropColumn('is_managed');
            
            // Revert status enum (note: this might fail if 'archived' records exist)
            $table->enum('status', ['active', 'blocked', 'maintenance', 'construction'])
                  ->default('active')
                  ->change();
        });
    }
};