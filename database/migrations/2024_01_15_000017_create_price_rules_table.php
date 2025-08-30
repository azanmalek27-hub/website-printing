<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('price_rules', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code')->unique();
            $table->enum('rule_type', ['seasonal', 'bulk', 'coupon', 'tier', 'product_specific'])->default('coupon');
            $table->json('config'); // Rule-specific configuration
            $table->decimal('discount_percent', 5, 2)->nullable();
            $table->decimal('discount_amount', 10, 2)->nullable();
            $table->decimal('minimum_amount', 10, 2)->nullable();
            $table->integer('usage_limit')->nullable();
            $table->integer('usage_count')->default(0);
            $table->timestamp('valid_from')->nullable();
            $table->timestamp('valid_until')->nullable();
            $table->boolean('active')->default(true);
            $table->timestamps();

            $table->index(['rule_type', 'active']);
            $table->index(['valid_from', 'valid_until']);
            $table->index('code');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('price_rules');
    }
};