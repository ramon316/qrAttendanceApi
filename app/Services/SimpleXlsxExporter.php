<?php

namespace App\Services;

use RuntimeException;
use ZipArchive;

class SimpleXlsxExporter
{
    /**
     * Genera un archivo Excel (.xlsx) válido (OOXML) en una ruta temporal y devuelve dicha ruta.
     *
     * @param string $sheetTitle
     * @param array<int, string> $headers
     * @param array<int, array<int, string|int|float|null>> $rows
     * @param array<int, float> $columnWidths
     * @return string Ruta del archivo .xlsx temporal generado
     */
    public function generateTempFile(
        string $sheetTitle,
        array $headers,
        array $rows,
        array $columnWidths = []
    ): string {
        if (!class_exists(ZipArchive::class)) {
            throw new RuntimeException('La extensión ZipArchive de PHP no está disponible para generar archivos .xlsx.');
        }

        $tempPath = tempnam(sys_get_temp_dir(), 'xlsx_');
        if ($tempPath === false) {
            throw new RuntimeException('No se pudo crear el archivo temporal para la exportación a Excel.');
        }

        $zip = new ZipArchive();
        if ($zip->open($tempPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            @unlink($tempPath);
            throw new RuntimeException('No se pudo inicializar el archivo .xlsx.');
        }

        $safeSheetTitle = mb_substr(preg_replace('/[:\\\\\/\?\*\[\]]/', '', $sheetTitle) ?: 'Datos', 0, 31);

        $zip->addFromString('[Content_Types].xml', $this->buildContentTypesXml());
        $zip->addFromString('_rels/.rels', $this->buildRootRelsXml());
        $zip->addFromString('xl/workbook.xml', $this->buildWorkbookXml($safeSheetTitle));
        $zip->addFromString('xl/_rels/workbook.xml.rels', $this->buildWorkbookRelsXml());
        $zip->addFromString('xl/styles.xml', $this->buildStylesXml());
        $zip->addFromString('xl/worksheets/sheet1.xml', $this->buildSheetXml($headers, $rows, $columnWidths));

        $zip->close();

        return $tempPath;
    }

    private function buildContentTypesXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            . '<Default Extension="xml" ContentType="application/xml"/>'
            . '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            . '<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
            . '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
            . '</Types>';
    }

    private function buildRootRelsXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            . '</Relationships>';
    }

    private function buildWorkbookXml(string $sheetTitle): string
    {
        $escapedTitle = $this->escapeXml($sheetTitle);

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" '
            . 'xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . '<sheets>'
            . '<sheet name="' . $escapedTitle . '" sheetId="1" r:id="rId1"/>'
            . '</sheets>'
            . '</workbook>';
    }

    private function buildWorkbookRelsXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
            . '<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
            . '</Relationships>';
    }

    private function buildStylesXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<fonts count="2">'
            . '<font><sz val="11"/><name val="Calibri"/></font>'
            . '<font><b/><sz val="11"/><color rgb="FFFFFFFF"/><name val="Calibri"/></font>'
            . '</fonts>'
            . '<fills count="3">'
            . '<fill><patternFill patternType="none"/></fill>'
            . '<fill><patternFill patternType="gray125"/></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FF1E40AF"/><bgColor indexed="64"/></patternFill></fill>'
            . '</fills>'
            . '<borders count="2">'
            . '<border><left/><right/><top/><bottom/><diagonal/></border>'
            . '<border>'
            . '<left style="thin"><color rgb="FFD1D5DB"/></left>'
            . '<right style="thin"><color rgb="FFD1D5DB"/></right>'
            . '<top style="thin"><color rgb="FFD1D5DB"/></top>'
            . '<bottom style="thin"><color rgb="FFD1D5DB"/></bottom>'
            . '</border>'
            . '</borders>'
            . '<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            . '<cellXfs count="2">'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyBorder="1"/>'
            . '<xf numFmtId="0" fontId="1" fillId="2" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1">'
            . '<alignment horizontal="center" vertical="center"/>'
            . '</xf>'
            . '</cellXfs>'
            . '</styleSheet>';
    }

    /**
     * @param array<int, string> $headers
     * @param array<int, array<int, string|int|float|null>> $rows
     * @param array<int, float> $columnWidths
     */
    private function buildSheetXml(array $headers, array $rows, array $columnWidths): string
    {
        $xml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">';

        if (!empty($columnWidths)) {
            $xml .= '<cols>';
            foreach ($columnWidths as $index => $width) {
                $colNum = $index + 1;
                $xml .= '<col min="' . $colNum . '" max="' . $colNum . '" width="' . $width . '" customWidth="1"/>';
            }
            $xml .= '</cols>';
        }

        $xml .= '<sheetData>';

        // Fila 1: encabezados con estilo (s="1")
        $xml .= '<row r="1" ht="22" customHeight="1">';
        foreach ($headers as $colIndex => $header) {
            $cellRef = $this->columnLetter($colIndex) . '1';
            $xml .= '<c r="' . $cellRef . '" t="inlineStr" s="1"><is><t>'
                . $this->escapeXml((string) $header)
                . '</t></is></c>';
        }
        $xml .= '</row>';

        // Filas de datos
        $rowNum = 2;
        foreach ($rows as $row) {
            $xml .= '<row r="' . $rowNum . '">';
            foreach ($row as $colIndex => $value) {
                $cellRef = $this->columnLetter($colIndex) . $rowNum;
                if (is_int($value) || is_float($value)) {
                    $xml .= '<c r="' . $cellRef . '" s="0"><v>' . $value . '</v></c>';
                } else {
                    $xml .= '<c r="' . $cellRef . '" t="inlineStr" s="0"><is><t>'
                        . $this->escapeXml((string) ($value ?? ''))
                        . '</t></is></c>';
                }
            }
            $xml .= '</row>';
            $rowNum++;
        }

        $xml .= '</sheetData>';

        // Activar AutoFilter en el rango de encabezados
        $lastCol = $this->columnLetter(max(0, count($headers) - 1));
        $lastRow = max(1, $rowNum - 1);
        $xml .= '<autoFilter ref="A1:' . $lastCol . $lastRow . '"/>';

        $xml .= '</worksheet>';

        return $xml;
    }

    private function columnLetter(int $index): string
    {
        $letter = '';
        $num = $index + 1;
        while ($num > 0) {
            $rem = ($num - 1) % 26;
            $letter = chr(65 + $rem) . $letter;
            $num = intdiv($num - 1, 26);
        }

        return $letter;
    }

    private function escapeXml(string $value): string
    {
        // Eliminar caracteres de control XML inválidos
        $clean = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/', '', $value) ?? '';

        return htmlspecialchars($clean, ENT_XML1 | ENT_QUOTES, 'UTF-8');
    }
}
