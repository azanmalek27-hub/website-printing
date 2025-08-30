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
        // Skip notifications table if it already exists (Laravel's default)
        if (!Schema::hasTable('notifications')) {
            Schema::create('notifications', function (Blueprint $table) {
                $table->id();
                $table->string('type'); // notification type class
                $table->morphs('notifiable'); // user_id, user_type (polymorphic)
                $table->text('data'); // JSON data
                $table->timestamp('read_at')->nullable();
                $table->timestamps();
                
                $table->index(['notifiable_type', 'notifiable_id']);
                $table->index('read_at');
            });
        }

        Schema::create('user_notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('title');
            $table->text('message');
            $table->string('type')->default('info'); // success, info, warning, error
            $table->string('icon')->nullable();
            $table->json('action_data')->nullable(); // buttons, links, etc.
            $table->boolean('is_read')->default(false);
            $table->boolean('is_important')->default(false);
            $table->string('category')->default('general'); // order, payment, system, etc.
            $table->foreignId('related_id')->nullable(); // related model ID (order, product, etc.)
            $table->string('related_type')->nullable(); // related model type
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
            
            $table->index(['user_id', 'is_read']);
            $table->index(['user_id', 'category']);
            $table->index(['user_id', 'is_important']);
            $table->index('expires_at');
        });

        Schema::create('notification_preferences', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('channel'); // email, sms, push, in_app
            $table->string('event_type'); // order_status, artwork_approved, payment_received, etc.
            $table->boolean('enabled')->default(true);
            $table->json('settings')->nullable(); // timing, frequency, etc.
            $table->timestamps();
            
            $table->unique(['user_id', 'channel', 'event_type']);
            $table->index(['user_id', 'enabled']);
        });

        Schema::create('notification_templates', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('type'); // email, sms, push, in_app
            $table->string('event'); // order_created, artwork_approved, etc.
            $table->string('subject')->nullable();
            $table->text('template');
            $table->json('variables')->nullable(); // available template variables
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            
            $table->index(['type', 'event']);
            $table->index('is_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notification_templates');
        Schema::dropIfExists('notification_preferences');
        Schema::dropIfExists('user_notifications');
        Schema::dropIfExists('notifications');
    }
};
