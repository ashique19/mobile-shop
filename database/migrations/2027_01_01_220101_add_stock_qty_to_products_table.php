<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('products', 'stock_qty')) {
            Schema::table('products', function (Blueprint $table): void {
                $table->integer('stock_qty')->default(0)->after('is_serialized');
                $table->integer('low_stock_threshold')->default(5)->after('stock_qty');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('products', 'stock_qty')) {
            Schema::table('products', function (Blueprint $table): void {
                $table->dropColumn(['stock_qty', 'low_stock_threshold']);
            });
        }
    }
};
