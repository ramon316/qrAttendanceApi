<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SorteoJubilado;
use App\Services\SimpleXlsxExporter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SorteoJubiladosController extends Controller
{
    public function index()
    {
        return view('admin.sorteo-jubilados.index');
    }

    /**
     * Exporta el listado de registros del Sorteo de Jubilados a un archivo Excel (.xlsx).
     */
    public function export(SimpleXlsxExporter $exporter): BinaryFileResponse
    {
        $registros = SorteoJubilado::with(['user', 'genero', 'adscripcion', 'categoria', 'turno'])
            ->orderBy('id', 'asc')
            ->get();

        $headers = [
            'Folio',
            'Matrícula',
            'Nombre Completo',
            'Teléfono',
            'Correo Electrónico',
            'CURP',
            'Edad',
            'Género',
            'Adscripción',
            'Categoría',
            'Turno',
            'Tipo de Registro',
            'Archivo Tarjetón',
            'Tamaño PDF (KB)',
            'Fecha de Registro',
        ];

        $rows = [];
        foreach ($registros as $reg) {
            $rows[] = [
                $reg->folio ?? '',
                $reg->participante_matricula,
                $reg->participante_nombre,
                $reg->telefono ?? '',
                $reg->participante_correo,
                $reg->curp ?? '',
                $reg->edad,
                $reg->genero?->nombre ?? 'N/A',
                $reg->adscripcion?->nombre ?? 'N/A',
                $reg->categoria?->nombre ?? 'N/A',
                $reg->turno?->nombre ?? 'N/A',
                $reg->user_id ? 'Con cuenta' : 'Directo (sin cuenta)',
                $reg->tarjeton_pago_nombre ?? 'tarjeton_pago.pdf',
                $reg->tarjeton_pago_size ? round($reg->tarjeton_pago_size / 1024, 1) : 0,
                $reg->created_at?->format('d/m/Y H:i:s') ?? '',
            ];
        }

        $columnWidths = [14, 16, 30, 16, 28, 22, 10, 18, 32, 30, 20, 22, 26, 16, 22];

        $tempFile = $exporter->generateTempFile(
            'Sorteo Jubilados',
            $headers,
            $rows,
            $columnWidths
        );

        $filename = 'sorteo-jubilados-' . date('Y-m-d') . '.xlsx';

        return response()
            ->download($tempFile, $filename, [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            ])
            ->deleteFileAfterSend(true);
    }

    /**
     * Sirve de forma segura el tarjetón de pago PDF de un participante al administrador.
     */
    public function tarjeton(Request $request, SorteoJubilado $sorteoJubilado): StreamedResponse
    {
        abort_unless(
            !empty($sorteoJubilado->tarjeton_pago_path)
            && Storage::disk('local')->exists($sorteoJubilado->tarjeton_pago_path),
            404,
            'El archivo PDF del tarjetón no se encontró en el servidor.'
        );

        $downloadName = $sorteoJubilado->folio . '_' . ($sorteoJubilado->tarjeton_pago_nombre ?: 'tarjeton_pago.pdf');

        if ($request->boolean('download')) {
            return Storage::disk('local')->download(
                $sorteoJubilado->tarjeton_pago_path,
                $downloadName,
                ['Content-Type' => 'application/pdf']
            );
        }

        return Storage::disk('local')->response(
            $sorteoJubilado->tarjeton_pago_path,
            $downloadName,
            ['Content-Type' => 'application/pdf']
        );
    }
}
