<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('category_product', function (Blueprint $table) {
            $table->foreignId('category_id')->constrained()->restrictOnDelete();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->primary(['category_id', 'product_id']);
        });

        DB::table('category_product')->insertUsing(
            ['category_id', 'product_id'],
            DB::table('products')->select(['category_id', 'id']),
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('category_product');
    }
};
