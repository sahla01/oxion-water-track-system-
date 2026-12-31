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
        Schema::create('stock_adjustment_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('stock_adjustment_id')
                ->constrained('stock_adjustments')
                ->onDelete('cascade');
            $table->unsignedBigInteger('product_id');
            $table->decimal('system_quantity', 12, 2)->default(0);
            $table->decimal('physical_quantity', 12, 2)->default(0);
            $table->decimal('difference_quantity', 12, 2)->default(0);
            $table->decimal('cost_price', 12, 4)->default(0);
            $table->decimal('adjustment_value', 14, 4)->default(0);
            $table->unsignedBigInteger('stock_original_id')->nullable();

            $table->foreign('product_id')->references('id')->on('products')->onDelete('restrict');
            $table->foreign('stock_original_id')->references('id')->on('stock_originals')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_adjustment_items');
    }
};
