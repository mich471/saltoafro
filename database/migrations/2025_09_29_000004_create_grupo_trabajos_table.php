<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('grupo_trabajos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->text('descripcion')->nullable();
            $table->timestamps();
        });
        Schema::create('grupo_trabajo_user', function (Blueprint $table) {
            $table->id();
            $table->foreignId('grupo_trabajo_id')->constrained('grupo_trabajos')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('grupo_trabajo_user');
        Schema::dropIfExists('grupo_trabajos');
    }
};
