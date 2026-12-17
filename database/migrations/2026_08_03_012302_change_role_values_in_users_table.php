<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            \Illuminate\Support\Facades\Schema::table('users', fn ($table) =>
                $table->string('role')->default('empleado')->change()
            );
            DB::table('users')->where('role', 'cliente')->update(['role' => 'empleado']);
            return;
        }
        // Primero permitimos temporalmente los tres valores.
        DB::statement("
            ALTER TABLE users
            MODIFY COLUMN role ENUM('admin', 'cliente', 'empleado')
            NOT NULL DEFAULT 'empleado'
        ");

        // Convertimos los usuarios existentes.
        DB::table('users')
            ->where('role', 'cliente')
            ->update(['role' => 'empleado']);

        // Finalmente dejamos solamente los roles definitivos.
        DB::statement("
            ALTER TABLE users
            MODIFY COLUMN role ENUM('admin', 'empleado')
            NOT NULL DEFAULT 'empleado'
        ");
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            DB::table('users')->where('role', 'empleado')->update(['role' => 'cliente']);
            \Illuminate\Support\Facades\Schema::table('users', fn ($table) =>
                $table->enum('role', ['cliente', 'admin'])->default('cliente')->change()
            );
            return;
        }
        // Permitimos temporalmente ambos valores.
        DB::statement("
            ALTER TABLE users
            MODIFY COLUMN role ENUM('admin', 'empleado', 'cliente')
            NOT NULL DEFAULT 'cliente'
        ");

        DB::table('users')
            ->where('role', 'empleado')
            ->update(['role' => 'cliente']);

        DB::statement("
            ALTER TABLE users
            MODIFY COLUMN role ENUM('admin', 'cliente')
            NOT NULL DEFAULT 'cliente'
        ");
    }
};