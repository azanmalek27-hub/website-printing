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
        Schema::create('printing_technologies', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('dpi_range');
            $table->boolean('weatherproof')->default(false);
            $table->decimal('speed_factor', 3, 2)->default(1.00);
            $table->decimal('price_multiplier', 3, 2)->default(1.00);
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
        Schema::dropIfExists('printing_technologies');
    }
};
