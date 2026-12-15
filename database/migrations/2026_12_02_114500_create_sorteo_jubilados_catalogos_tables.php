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
        Schema::create('generos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 60)->unique();
            $table->boolean('activo')->default(true)->index();
            $table->timestamps();
        });

        Schema::create('turnos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 80)->unique();
            $table->boolean('activo')->default(true)->index();
            $table->timestamps();
        });

        Schema::create('adscripciones', function (Blueprint $table) {
            $table->id();
            $table->string('clave', 30)->nullable()->unique();
            $table->string('nombre', 180)->unique();
            $table->boolean('activo')->default(true)->index();
            $table->timestamps();
        });

        Schema::create('categorias', function (Blueprint $table) {
            $table->id();
            $table->string('clave', 30)->nullable()->unique();
            $table->string('nombre', 180)->unique();
            $table->boolean('activo')->default(true)->index();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categorias');
        Schema::dropIfExists('adscripciones');
        Schema::dropIfExists('turnos');
        Schema::dropIfExists('generos');
    }
};
