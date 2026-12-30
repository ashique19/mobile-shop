<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('products', 'is_serialized')) {
            Schema::table('products', function (Blueprint $table): void {
                $table->boolean('is_serialized')->default(false)->after('item_type');
            });
        }

        if (! Schema::hasColumn('pos_orders', 'vat_enabled')) {
            Schema::table('pos_orders', function (Blueprint $table): void {
                $table->boolean('vat_enabled')->default(true)->after('status');
            });
        }

        if (! Schema::hasTable('product_serials')) {
            Schema::create('product_serials', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
                $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete();
                $table->string('serial_number', 120)->unique();
                $table->decimal('cost_price', 12, 4)->nullable();
                $table->string('status', 24)->default('in_stock')->index();
                $table->foreignId('pos_order_id')->nullable()->constrained('pos_orders')->nullOnDelete();
                $table->foreignId('invoice_id')->nullable()->constrained('invoices')->nullOnDelete();
                $table->timestamp('sold_at')->nullable();
                $table->text('notes')->nullable();
                $table->timestamps();

                $table->index(['product_id', 'status']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('product_serials');

        if (Schema::hasColumn('pos_orders', 'vat_enabled')) {
            Schema::table('pos_orders', function (Blueprint $table): void {
                $table->dropColumn('vat_enabled');
            });
        }

        if (Schema::hasColumn('products', 'is_serialized')) {
            Schema::table('products', function (Blueprint $table): void {
                $table->dropColumn('is_serialized');
            });
        }
    }
};
