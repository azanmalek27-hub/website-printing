<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('artwork_files', function (Blueprint $table) {
            $table->unsignedBigInteger('order_item_id')->nullable()->after('user_id');
            $table->string('proof_path')->nullable()->after('thumbnail_path');
            $table->enum('proof_status', ['pending', 'approved', 'rejected'])->default('pending')->after('status');
            $table->text('proof_message')->nullable()->after('proof_status');
            $table->timestamp('proof_generated_at')->nullable()->after('proof_message');
            $table->timestamp('proof_approved_at')->nullable()->after('proof_generated_at');
            
            $table->foreign('order_item_id')->references('id')->on('order_items')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::table('artwork_files', function (Blueprint $table) {
            $table->dropForeign(['order_item_id']);
            $table->dropColumn([
                'order_item_id', 'proof_path', 'proof_status', 
                'proof_message', 'proof_generated_at', 'proof_approved_at'
            ]);
        });
    }
};