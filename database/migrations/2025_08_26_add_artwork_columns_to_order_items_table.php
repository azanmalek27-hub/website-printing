<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('order_items', function (Blueprint $table) {
            // Only add columns if they don't already exist
            if (!Schema::hasColumn('order_items', 'width_ft')) {
                $table->decimal('width_ft', 8, 2)->nullable()->after('quantity');
            }
            if (!Schema::hasColumn('order_items', 'height_ft')) {
                $table->decimal('height_ft', 8, 2)->nullable()->after('width_ft');
            }
            if (!Schema::hasColumn('order_items', 'area_sqft')) {
                $table->decimal('area_sqft', 10, 4)->nullable()->after('height_ft');
            }
            if (!Schema::hasColumn('order_items', 'artwork_status')) {
                $table->enum('artwork_status', ['pending', 'uploaded', 'review_required', 'approved', 'rejected'])->default('pending')->after('total_price');
            }
            if (!Schema::hasColumn('order_items', 'artwork_notes')) {
                $table->text('artwork_notes')->nullable()->after('artwork_status');
            }
        });
    }

    public function down()
    {
        Schema::table('order_items', function (Blueprint $table) {
            $table->dropColumn(['width_ft', 'height_ft', 'area_sqft', 'artwork_status', 'artwork_notes']);
        });
    }
};