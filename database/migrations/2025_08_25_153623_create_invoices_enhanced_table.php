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
        // Check if existing invoices table exists and enhance it
        if (Schema::hasTable('invoices')) {
            Schema::table('invoices', function (Blueprint $table) {
                // Add missing columns to existing invoices table if they don't exist
                if (!Schema::hasColumn('invoices', 'invoice_number')) {
                    $table->string('invoice_number')->unique()->after('id');
                }
                if (!Schema::hasColumn('invoices', 'status')) {
                    $table->enum('status', ['draft', 'sent', 'paid', 'overdue', 'cancelled'])->default('draft');
                }
                if (!Schema::hasColumn('invoices', 'pdf_path')) {
                    $table->string('pdf_path')->nullable();
                }
                if (!Schema::hasColumn('invoices', 'sent_at')) {
                    $table->timestamp('sent_at')->nullable();
                }
                if (!Schema::hasColumn('invoices', 'paid_at')) {
                    $table->timestamp('paid_at')->nullable();
                }
                if (!Schema::hasColumn('invoices', 'due_date')) {
                    $table->date('due_date');
                }
                if (!Schema::hasColumn('invoices', 'notes')) {
                    $table->text('notes')->nullable();
                }
                if (!Schema::hasColumn('invoices', 'tax_rate')) {
                    $table->decimal('tax_rate', 5, 2)->default(0);
                }
                if (!Schema::hasColumn('invoices', 'discount_amount')) {
                    $table->decimal('discount_amount', 10, 2)->default(0);
                }
                if (!Schema::hasColumn('invoices', 'terms_conditions')) {
                    $table->text('terms_conditions')->nullable();
                }
            });
        } else {
            // Create new invoices table if it doesn't exist
            Schema::create('invoices', function (Blueprint $table) {
                $table->id();
                $table->string('invoice_number')->unique();
                $table->foreignId('order_id')->constrained()->onDelete('cascade');
                $table->foreignId('user_id')->constrained()->onDelete('cascade');
                $table->enum('status', ['draft', 'sent', 'paid', 'overdue', 'cancelled'])->default('draft');
                $table->decimal('subtotal', 10, 2);
                $table->decimal('tax_rate', 5, 2)->default(0);
                $table->decimal('tax_amount', 10, 2)->default(0);
                $table->decimal('discount_amount', 10, 2)->default(0);
                $table->decimal('total', 10, 2);
                $table->date('due_date');
                $table->timestamp('sent_at')->nullable();
                $table->timestamp('paid_at')->nullable();
                $table->string('pdf_path')->nullable();
                $table->text('notes')->nullable();
                $table->text('terms_conditions')->nullable();
                $table->timestamps();
                
                $table->index(['user_id', 'status']);
                $table->index('due_date');
                $table->index('status');
            });
        }

        Schema::create('invoice_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invoice_id')->constrained()->onDelete('cascade');
            $table->foreignId('order_item_id')->nullable()->constrained()->onDelete('set null');
            $table->string('description');
            $table->integer('quantity');
            $table->decimal('unit_price', 10, 2);
            $table->decimal('total', 10, 2);
            $table->timestamps();
        });

        Schema::create('invoice_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invoice_id')->constrained()->onDelete('cascade');
            $table->decimal('amount', 10, 2);
            $table->string('method'); // cash, bank_transfer, credit_card, etc.
            $table->string('reference')->nullable();
            $table->text('notes')->nullable();
            $table->timestamp('paid_at');
            $table->timestamps();
        });

        Schema::create('invoice_templates', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('type')->default('standard'); // standard, proforma, credit_note
            $table->text('header_html');
            $table->text('footer_html');
            $table->json('styles')->nullable(); // CSS styles
            $table->json('settings')->nullable(); // template settings
            $table->boolean('is_default')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoice_templates');
        Schema::dropIfExists('invoice_payments');
        Schema::dropIfExists('invoice_items');
        
        // Only drop if we created it, otherwise just remove our columns
        if (Schema::hasTable('invoices')) {
            $columnsToRemove = [
                'invoice_number', 'status', 'pdf_path', 'sent_at', 
                'paid_at', 'due_date', 'notes', 'tax_rate', 
                'discount_amount', 'terms_conditions'
            ];
            
            Schema::table('invoices', function (Blueprint $table) use ($columnsToRemove) {
                foreach ($columnsToRemove as $column) {
                    if (Schema::hasColumn('invoices', $column)) {
                        $table->dropColumn($column);
                    }
                }
            });
        }
    }
};
