<?php

namespace Database\Seeders;

use App\Models\Adscripcion;
use App\Models\Categoria;
use App\Models\Genero;
use App\Models\Turno;
use Illuminate\Database\Seeder;

class SorteoJubiladosCatalogSeeder extends Seeder
{
    /**
     * Carga opciones iniciales para los catálogos del Sorteo de Jubilados y Pensionados.
     */
    public function run(): void
    {
        $generos = [
            'Femenino',
            'Masculino',
            'No binario',
            'Prefiero no especificar',
        ];

        foreach ($generos as $nombre) {
            Genero::firstOrCreate(['nombre' => $nombre], ['activo' => true]);
        }

        $turnos = [
            'Matutino',
            'Vespertino',
            'Nocturno',
            'Jornada Acumulada',
            'Mixto',
            'Especial',
        ];

        foreach ($turnos as $nombre) {
            Turno::firstOrCreate(['nombre' => $nombre], ['activo' => true]);
        }

        $adscripciones = [
            'HGR No. 1 Morelos (Chihuahua)',
            'HGO No. 15 (Chihuahua)',
            'HGZ No. 6 (Ciudad Juárez)',
            'HGR No. 66 (Ciudad Juárez)',
            'HGZ No. 35 (Ciudad Juárez)',
            'HGZ No. 11 (Delicias)',
            'HGZ No. 16 (Cuauhtémoc)',
            'HGZ No. 23 (Hidalgo del Parral)',
            'HGZ No. 22 (Nuevo Casas Grandes)',
            'UMF No. 33 (Chihuahua)',
            'UMF No. 44 (Chihuahua)',
            'UMF No. 2 (Chihuahua)',
            'UMF No. 4 (Chihuahua)',
            'UMF No. 47 (Ciudad Juárez)',
            'UMF No. 48 (Ciudad Juárez)',
            'UMF No. 64 (Ciudad Juárez)',
            'Delegación Estatal Chihuahua',
            'Subdelegación Chihuahua',
            'Subdelegación Ciudad Juárez',
            'Guardería Ordinaria IMSS',
            'Centro de Seguridad Social (CSS)',
            'Almacén Delegacional',
            'Otra Adscripción',
        ];

        foreach ($adscripciones as $nombre) {
            Adscripcion::firstOrCreate(['nombre' => $nombre], ['activo' => true]);
        }

        $categorias = [
            'Médico Familiar',
            'Médico No Familiar (Especialista)',
            'Enfermera General',
            'Enfermera Especialista',
            'Auxiliar de Enfermería General',
            'Enfermera Jefe de Piso',
            'Auxiliar Universal de Oficinas',
            'Asistente Médica',
            'Auxiliar de Almacén',
            'Auxiliar de Servicios de Intendencia',
            'Camillero en Unidades Hospitalarias',
            'Chofer',
            'Laboratorista / Químico Clínico',
            'Técnico Radiólogo',
            'Trabajador Social',
            'Nutricionista Dietista',
            'Manejador de Alimentos',
            'Auxiliar de Limpieza e Higiene',
            'Técnico en Conservación y Mantenimiento',
            'Estomatólogo',
            'Psicólogo Clínico',
            'Terapista Físico',
            'Educadora / Puericultista',
            'Operador de Servicios de Lavandería',
            'Otra Categoría',
        ];

        foreach ($categorias as $nombre) {
            Categoria::firstOrCreate(['nombre' => $nombre], ['activo' => true]);
        }
    }
}
