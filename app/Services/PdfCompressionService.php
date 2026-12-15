<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class PdfCompressionService
{
    public const MAX_SIZE_BYTES = 204800; // 200 KB

    /**
     * Valida, comprime si excede 200 KB (respaldo del lado del servidor con Ghostscript si está disponible)
     * y almacena de forma privada el tarjetón de pago en formato PDF.
     *
     * @param UploadedFile $file
     * @param string $directory
     * @param string $disk
     * @return array{path: string, nombre: string, size: int, compressed: bool}
     * @throws RuntimeException
     */
    public function processAndStore(
        UploadedFile $file,
        string $directory = 'sorteo_jubilados/tarjetones',
        string $disk = 'local'
    ): array {
        $realPath = $file->getRealPath();

        if (!$realPath || !is_readable($realPath)) {
            throw new RuntimeException('No se pudo leer el archivo PDF subido.');
        }

        // Verificar cabecera mágica real de PDF (%PDF-)
        $handle = fopen($realPath, 'rb');
        $header = $handle ? fread($handle, 5) : '';
        if ($handle) {
            fclose($handle);
        }

        if ($header !== '%PDF-') {
            throw new RuntimeException('El archivo adjunto no es un documento PDF válido.');
        }

        $originalName = $file->getClientOriginalName() ?: 'tarjeton_pago.pdf';
        $safeFileName = Str::uuid()->toString() . '.pdf';
        $targetRelativePath = trim($directory, '/') . '/' . $safeFileName;

        $currentSize = filesize($realPath);
        if ($currentSize === false) {
            throw new RuntimeException('No se pudo determinar el tamaño del archivo PDF.');
        }

        // Caso 1: Ya cumple con <= 200 KB
        if ($currentSize <= self::MAX_SIZE_BYTES) {
            Storage::disk($disk)->put($targetRelativePath, file_get_contents($realPath));

            return [
                'path'       => $targetRelativePath,
                'nombre'     => $originalName,
                'size'       => $currentSize,
                'compressed' => false,
            ];
        }

        // Caso 2: Respaldo de compresión en servidor con Ghostscript si está disponible
        $compressedTemp = $this->compressWithGhostscript($realPath);

        if ($compressedTemp !== null) {
            $compressedSize = filesize($compressedTemp);
            try {
                if ($compressedSize !== false && $compressedSize <= self::MAX_SIZE_BYTES) {
                    Storage::disk($disk)->put($targetRelativePath, file_get_contents($compressedTemp));

                    return [
                        'path'       => $targetRelativePath,
                        'nombre'     => $originalName,
                        'size'       => $compressedSize,
                        'compressed' => true,
                    ];
                }
            } finally {
                @unlink($compressedTemp);
            }
        }

        $sizeKb = round($currentSize / 1024, 1);

        throw new RuntimeException(
            "El tarjetón de pago supera el límite permitido de 200 KB (tamaño recibido: {$sizeKb} KB). "
            . 'Por favor, adjunta únicamente la página de tu tarjetón en un PDF más ligero.'
        );
    }

    /**
     * Intenta comprimir el PDF usando Ghostscript si el binario y exec() están habilitados en el servidor.
     */
    private function compressWithGhostscript(string $inputPath): ?string
    {
        if (!function_exists('exec')) {
            return null;
        }

        $disabled = array_map('trim', explode(',', (string) ini_get('disable_functions')));
        if (in_array('exec', $disabled, true)) {
            return null;
        }

        $gsBinary = $this->detectGhostscriptBinary();
        if ($gsBinary === null) {
            return null;
        }

        $profiles = [
            ['setting' => '/ebook', 'dpi' => 96],
            ['setting' => '/screen', 'dpi' => 72],
            ['setting' => '/screen', 'dpi' => 60],
        ];

        $bestPath = null;
        $bestSize = PHP_INT_MAX;

        foreach ($profiles as $profile) {
            $outputPath = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'pdf_opt_' . Str::random(12) . '.pdf';

            $cmd = sprintf(
                '%s -sDEVICE=pdfwrite -dCompatibilityLevel=1.4 -dPDFSETTINGS=%s '
                . '-dNOPAUSE -dQUIET -dBATCH -dDownsampleColorImages=true -dColorImageResolution=%d '
                . '-dDownsampleGrayImages=true -dGrayImageResolution=%d '
                . '-dDownsampleMonoImages=true -dMonoImageResolution=%d '
                . '-sOutputFile=%s %s',
                escapeshellcmd($gsBinary),
                $profile['setting'],
                $profile['dpi'],
                $profile['dpi'],
                $profile['dpi'],
                escapeshellarg($outputPath),
                escapeshellarg($inputPath)
            );

            $output = [];
            $exitCode = 1;
            @exec($cmd, $output, $exitCode);

            if ($exitCode === 0 && is_file($outputPath)) {
                $size = filesize($outputPath);
                if ($size !== false && $size > 0 && $size < $bestSize) {
                    if ($bestPath !== null) {
                        @unlink($bestPath);
                    }
                    $bestPath = $outputPath;
                    $bestSize = $size;

                    if ($bestSize <= self::MAX_SIZE_BYTES) {
                        return $bestPath;
                    }
                } else {
                    @unlink($outputPath);
                }
            } else {
                @unlink($outputPath);
            }
        }

        return $bestPath;
    }

    private function detectGhostscriptBinary(): ?string
    {
        $candidates = DIRECTORY_SEPARATOR === '\\'
            ? ['gswin64c', 'gswin32c', 'gs']
            : ['gs'];

        $nullDevice = DIRECTORY_SEPARATOR === '\\' ? 'NUL' : '/dev/null';

        foreach ($candidates as $binary) {
            $output = [];
            $exitCode = 1;
            @exec(escapeshellcmd($binary) . " --version 2>{$nullDevice}", $output, $exitCode);
            if ($exitCode === 0) {
                return $binary;
            }
        }

        return null;
    }
}
