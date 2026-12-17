<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

   public function up(): void
    {
    Schema::create('products', function (Blueprint $table) {
        $table->id();

        $table->foreignId('category_id')
            ->constrained()
            ->onDelete('restrict');

        $table->foreignId('brand_id')
            ->constrained()
            ->onDelete('restrict');

        $table->string('model')->nullable();
        $table->string('capacity')->nullable();
        $table->string('color')->nullable();
        $table->string('imei')->nullable();

        $table->decimal('purchase_price', 12, 2);
        $table->decimal('sale_price', 12, 2);

        $table->unsignedInteger('stock');
        $table->text('description')->nullable();
        $table->boolean('is_active')->default(true);

        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
