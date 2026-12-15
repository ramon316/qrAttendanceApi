<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('sorteo_jubilados', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
        });

        Schema::table('sorteo_jubilados', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')->nullable()->change();
            $table->foreign('user_id')->references('id')->on('users')->nullOnDelete();

            $table->string('matricula', 20)->nullable()->unique()->after('folio');
            $table->string('nombre_completo', 180)->nullable()->after('matricula');
            $table->string('telefono', 20)->nullable()->after('nombre_completo');
            $table->string('correo', 150)->nullable()->after('telefono');
        });

        // Rellenar datos en registros existentes que provienen de usuarios autenticados
        $existentes = DB::table('sorteo_jubilados')
            ->whereNotNull('user_id')
            ->get(['id', 'user_id']);

        foreach ($existentes as $reg) {
            $user = DB::table('users')
                ->where('id', $reg->user_id)
                ->first(['employee_id', 'name', 'email']);

            if ($user) {
                DB::table('sorteo_jubilados')
                    ->where('id', $reg->id)
                    ->update([
                        'matricula'       => $user->employee_id ?: null,
                        'nombre_completo' => $user->name ?: null,
                        'correo'          => $user->email ?: null,
                    ]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sorteo_jubilados', function (Blueprint $table) {
            $table->dropColumn(['matricula', 'nombre_completo', 'telefono', 'correo']);
        });

        Schema::table('sorteo_jubilados', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
        });

        Schema::table('sorteo_jubilados', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')->nullable(false)->change();
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
        });
    }
};
