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
        Schema::create('banner_order_finishings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('banner_order_id')->constrained()->onDelete('cascade');
            $table->foreignId('finishing_id')->constrained()->onDelete('cascade');
            $table->integer('qty')->default(1);
            $table->decimal('price_each', 8, 2);
            $table->decimal('total', 8, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('banner_order_finishings');
    }
};
