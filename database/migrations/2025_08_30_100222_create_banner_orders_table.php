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
        Schema::create('banner_orders', function (Blueprint $table) {
            $table->id();
            $table->string('product_slug')->default('banner');
            $table->foreignId('material_id')->constrained()->onDelete('cascade');
            $table->foreignId('technology_id')->constrained('printing_technologies')->onDelete('cascade');
            $table->decimal('width_value', 8, 3);
            $table->string('width_unit');
            $table->decimal('height_value', 8, 3);
            $table->string('height_unit');
            $table->decimal('sqft_cached', 8, 3);
            $table->integer('quantity');
            $table->json('pricing_breakdown');
            $table->decimal('subtotal', 10, 2);
            $table->decimal('sst', 8, 2)->default(0);
            $table->decimal('total', 10, 2);
            $table->foreignId('delivery_tier_id')->constrained()->onDelete('cascade');
            $table->text('additional_request')->nullable();
            $table->foreignId('artwork_id')->nullable()->constrained()->onDelete('set null');
            $table->timestamp('tc_agreed_at')->nullable();
            $table->string('status')->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('banner_orders');
    }
};
