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
        // Login attempts tracking
        Schema::create('login_attempts', function (Blueprint $table) {
            $table->id();
            $table->string('ip_address');
            $table->string('email')->nullable();
            $table->string('user_agent')->nullable();
            $table->enum('type', ['login', 'admin_login'])->default('login');
            $table->boolean('successful')->default(false);
            $table->text('failure_reason')->nullable();
            $table->timestamp('attempted_at');
            $table->timestamps();
            
            $table->index(['ip_address', 'attempted_at']);
            $table->index(['email', 'attempted_at']);
            $table->index(['successful', 'attempted_at']);
        });

        // Security events log
        Schema::create('security_events', function (Blueprint $table) {
            $table->id();
            $table->string('event_type'); // login_failure, suspicious_activity, password_change, etc.
            $table->string('severity')->default('info'); // low, medium, high, critical
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
            $table->string('ip_address');
            $table->string('user_agent')->nullable();
            $table->json('event_data')->nullable(); // additional event details
            $table->text('description');
            $table->boolean('resolved')->default(false);
            $table->timestamp('occurred_at');
            $table->timestamps();
            
            $table->index(['event_type', 'occurred_at']);
            $table->index(['severity', 'resolved']);
            $table->index(['ip_address', 'occurred_at']);
        });

        // IP whitelist/blacklist
        Schema::create('ip_access_control', function (Blueprint $table) {
            $table->id();
            $table->string('ip_address');
            $table->enum('type', ['whitelist', 'blacklist']);
            $table->enum('scope', ['admin', 'user', 'all'])->default('all');
            $table->text('reason')->nullable();
            $table->boolean('active')->default(true);
            $table->timestamp('expires_at')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
            
            $table->unique(['ip_address', 'type', 'scope']);
            $table->index(['type', 'active']);
            $table->index('expires_at');
        });

        // Two-Factor Authentication
        Schema::create('two_factor_auth', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->boolean('enabled')->default(false);
            $table->string('secret')->nullable();
            $table->json('recovery_codes')->nullable();
            $table->timestamp('enabled_at')->nullable();
            $table->timestamp('last_used_at')->nullable();
            $table->timestamps();
            
            $table->unique('user_id');
        });

        // Security settings
        Schema::create('security_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value');
            $table->string('description')->nullable();
            $table->enum('type', ['string', 'integer', 'boolean', 'json'])->default('string');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Session security
        Schema::create('user_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('session_id')->unique();
            $table->string('ip_address');
            $table->string('user_agent');
            $table->string('device_type')->nullable();
            $table->string('browser')->nullable();
            $table->string('platform')->nullable();
            $table->timestamp('last_activity');
            $table->boolean('is_current')->default(false);
            $table->timestamps();
            
            $table->index(['user_id', 'last_activity']);
            $table->index('session_id');
        });

        // Password history (prevent password reuse)
        Schema::create('password_history', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('password_hash');
            $table->timestamps();
            
            $table->index(['user_id', 'created_at']);
        });

        // Add security columns to users table if they don't exist
        if (Schema::hasTable('users')) {
            Schema::table('users', function (Blueprint $table) {
                if (!Schema::hasColumn('users', 'failed_login_attempts')) {
                    $table->integer('failed_login_attempts')->default(0);
                }
                if (!Schema::hasColumn('users', 'locked_until')) {
                    $table->timestamp('locked_until')->nullable();
                }
                if (!Schema::hasColumn('users', 'password_changed_at')) {
                    $table->timestamp('password_changed_at')->nullable();
                }
                if (!Schema::hasColumn('users', 'two_factor_enabled')) {
                    $table->boolean('two_factor_enabled')->default(false);
                }
                if (!Schema::hasColumn('users', 'security_question')) {
                    $table->string('security_question')->nullable();
                }
                if (!Schema::hasColumn('users', 'security_answer')) {
                    $table->string('security_answer')->nullable();
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove added columns from users table
        if (Schema::hasTable('users')) {
            Schema::table('users', function (Blueprint $table) {
                $columnsToRemove = [
                    'failed_login_attempts', 'locked_until', 'password_changed_at',
                    'two_factor_enabled', 'security_question', 'security_answer'
                ];
                
                foreach ($columnsToRemove as $column) {
                    if (Schema::hasColumn('users', $column)) {
                        $table->dropColumn($column);
                    }
                }
            });
        }

        Schema::dropIfExists('password_history');
        Schema::dropIfExists('user_sessions');
        Schema::dropIfExists('security_settings');
        Schema::dropIfExists('two_factor_auth');
        Schema::dropIfExists('ip_access_control');
        Schema::dropIfExists('security_events');
        Schema::dropIfExists('login_attempts');
    }
};
