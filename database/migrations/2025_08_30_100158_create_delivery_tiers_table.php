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
        Schema::create('delivery_tiers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->integer('lead_time_hours');
            $table->enum('pricing_type', ['multiplier', 'flat_fee']);
            $table->decimal('price_multiplier', 3, 2)->nullable();
            $table->decimal('flat_fee', 8, 2)->nullable();
            $table->text('description')->nullable();
            $table->string('icon')->nullable();
            $table->boolean('active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('delivery_tiers');
    }
};
