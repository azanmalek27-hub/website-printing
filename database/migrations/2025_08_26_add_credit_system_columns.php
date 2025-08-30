<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Add credit balance to users table
        Schema::table('users', function (Blueprint $table) {
            $table->decimal('credit_balance', 10, 2)->default(0.00)->after('customer_tier');
        });

        // Create credit transactions table
        Schema::create('credit_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->enum('type', ['credit_added', 'credit_used', 'refund', 'bonus', 'adjustment']);
            $table->decimal('amount', 10, 2); // Can be negative for deductions
            $table->decimal('balance_before', 10, 2);
            $table->decimal('balance_after', 10, 2);
            $table->text('description');
            $table->string('reference_type')->nullable(); // order_payment, manual_addition, etc.
            $table->unsignedBigInteger('reference_id')->nullable(); // order_id, etc.
            $table->unsignedBigInteger('processed_by')->nullable(); // admin who processed
            $table->timestamp('processed_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'created_at']);
            $table->index(['type', 'created_at']);
        });

        // Add status history to orders table
        Schema::table('orders', function (Blueprint $table) {
            $table->json('status_history')->nullable()->after('status');
            $table->timestamp('status_updated_at')->nullable()->after('status_history');
            $table->enum('delivery_method', ['pickup', 'delivery'])->default('pickup')->after('notes');
            $table->date('delivery_date_requested')->nullable()->after('delivery_method');
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('credit_balance');
        });

        Schema::dropIfExists('credit_transactions');

        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['status_history', 'status_updated_at', 'delivery_method', 'delivery_date_requested']);
        });
    }
};