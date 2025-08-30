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
        Schema::create('page_status', function (Blueprint $table) {
            $table->id();
            $table->string('route_name')->unique(); // Route name (e.g., 'products.inkjet.banner')
            $table->string('page_url')->unique(); // URL pattern (e.g., '/products/inkjet-printing/banner')
            $table->string('page_title'); // Human readable title
            $table->enum('status', ['active', 'blocked', 'maintenance', 'construction'])->default('active');
            $table->string('message')->nullable(); // Custom message to show when blocked
            $table->json('allowed_ips')->nullable(); // Array of IPs that can still access
            $table->json('allowed_roles')->nullable(); // Array of roles that can still access  
            $table->timestamp('blocked_at')->nullable();
            $table->unsignedBigInteger('blocked_by')->nullable(); // Admin user who blocked it
            $table->timestamps();
            
            $table->foreign('blocked_by')->references('id')->on('users')->onDelete('set null');
            $table->index(['status', 'route_name']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('page_status');
    }
};