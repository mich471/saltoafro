<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Actualizar valores de texto a enteros
        DB::table('users')->where('role', 'student')->update(['role' => 1]);
        DB::table('users')->where('role', 'admin')->update(['role' => 3]);
        // Cambiar tipo de columna
        Schema::table('users', function (Blueprint $table) {
            $table->integer('role')->default(1)->change();
        });
    }

    public function down(): void
    {
        // Volver a texto
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('student')->change();
        });
        DB::table('users')->where('role', 1)->update(['role' => 'student']);
        DB::table('users')->where('role', 3)->update(['role' => 'admin']);
    }
};
