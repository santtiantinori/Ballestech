<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            \Illuminate\Support\Facades\Schema::table('orders', fn ($table) =>
                $table->enum('status', ['pendiente', 'pagado', 'preparando', 'enviado', 'entregado', 'cancelado'])
                    ->default('pendiente')->change()
            );
            return;
        }
        DB::statement("
            ALTER TABLE orders
            MODIFY status ENUM(
                'pendiente',
                'pagado',
                'preparando',
                'enviado',
                'entregado',
                'cancelado'
            ) NOT NULL DEFAULT 'pendiente'
        ");
    }

    public function down(): void
    {
        DB::table('orders')->where('status', 'preparando')->update(['status' => 'pagado']);

        if (DB::getDriverName() === 'sqlite') {
            \Illuminate\Support\Facades\Schema::table('orders', fn ($table) =>
                $table->enum('status', ['pendiente', 'pagado', 'enviado', 'entregado', 'cancelado'])
                    ->default('pendiente')->change()
            );
            return;
        }
        DB::statement("
            ALTER TABLE orders
            MODIFY status ENUM(
                'pendiente',
                'pagado',
                'enviado',
                'entregado',
                'cancelado'
            ) NOT NULL DEFAULT 'pendiente'
        ");
    }
};