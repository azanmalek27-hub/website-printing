<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('payment_method')->nullable()->after('currency');
            $table->timestamp('paid_at')->nullable()->after('payment_method');
            $table->decimal('sst_amount', 10, 2)->default(0)->after('subtotal');
            $table->string('billing_name')->nullable()->after('notes');
            $table->string('billing_email')->nullable()->after('billing_name');
            $table->string('billing_phone')->nullable()->after('billing_email');
            $table->text('billing_address')->nullable()->after('billing_phone');
        });
    }

    public function down()
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'payment_method', 'paid_at', 'sst_amount',
                'billing_name', 'billing_email', 'billing_phone', 'billing_address'
            ]);
        });
    }
};