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
        Schema::table('sorteo_jubilados', function (Blueprint $table) {
            $table->string('tarjeton_pago_path', 255)->after('turno_id');
            $table->string('tarjeton_pago_nombre', 255)->nullable()->after('tarjeton_pago_path');
            $table->unsignedInteger('tarjeton_pago_size')->nullable()->after('tarjeton_pago_nombre')->comment('Tamaño final en bytes (máx. 200 KB)');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sorteo_jubilados', function (Blueprint $table) {
            $table->dropColumn([
                'tarjeton_pago_path',
                'tarjeton_pago_nombre',
                'tarjeton_pago_size',
            ]);
        });
    }
};
