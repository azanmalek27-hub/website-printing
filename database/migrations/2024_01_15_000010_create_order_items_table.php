<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->onDelete('cascade');
            $table->foreignId('product_id')->constrained()->onDelete('restrict');
            $table->foreignId('machine_id')->constrained()->onDelete('restrict');
            $table->foreignId('material_id')->constrained()->onDelete('restrict');
            $table->integer('width_inch');
            $table->integer('height_inch');
            $table->decimal('sqft', 8, 2);
            $table->integer('quantity')->default(1);
            $table->decimal('unit_price', 10, 2); // Price per sqft at time of order
            $table->decimal('finishing_total', 10, 2)->default(0.00);
            $table->decimal('line_total', 10, 2);
            $table->text('remarks')->nullable();
            $table->enum('artwork_status', [
                'pending', 'uploaded', 'reviewing', 'approved', 
                'rejected', 'revision_requested'
            ])->default('pending');
            $table->text('artwork_notes')->nullable();
            $table->timestamps();

            $table->index(['order_id', 'artwork_status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};