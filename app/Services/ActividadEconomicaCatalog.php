<?php

namespace App\Services;

use DOMDocument;
use RuntimeException;
use ZipArchive;

class ActividadEconomicaCatalog
{
    public function all(): array
    {
        $path = collect([
            resource_path('data/actividades-economicas.xlsx'),
            base_path('ACTIVIDADES-ECONÓMICAS-1.xlsx'),
        ])->first(fn (string $candidate): bool => is_file($candidate));

        $archive = new ZipArchive();

        if (!is_string($path) || $archive->open($path) !== true) {
            throw new RuntimeException('No se pudo abrir el catálogo de actividades económicas.');
        }

        try {
            $sharedStringsXml = $archive->getFromName('xl/sharedStrings.xml');
            $worksheetXml = $archive->getFromName('xl/worksheets/sheet1.xml');

            if (!is_string($sharedStringsXml) || !is_string($worksheetXml)) {
                throw new RuntimeException('El catálogo de actividades económicas no tiene el formato esperado.');
            }

            $sharedStringsDocument = new DOMDocument();
            $worksheetDocument = new DOMDocument();

            if (!$sharedStringsDocument->loadXML($sharedStringsXml, LIBXML_NONET)
                || !$worksheetDocument->loadXML($worksheetXml, LIBXML_NONET)) {
                throw new RuntimeException('No se pudo leer el catálogo de actividades económicas.');
            }

            $sharedStrings = [];
            foreach ($sharedStringsDocument->getElementsByTagName('si') as $item) {
                $sharedStrings[] = $item->textContent;
            }

            $activities = [];
            foreach ($worksheetDocument->getElementsByTagName('row') as $row) {
                $cells = [];
                foreach ($row->getElementsByTagName('c') as $cell) {
                    $column = preg_replace('/\d+/', '', $cell->getAttribute('r'));
                    if (!in_array($column, ['A', 'B'], true)) {
                        continue;
                    }

                    $valueNode = $cell->getElementsByTagName('v')->item(0);
                    $value = $valueNode?->textContent ?? '';
                    if ($cell->getAttribute('t') === 's') {
                        $value = $sharedStrings[(int) $value] ?? '';
                    }

                    $cells[$column] = trim($value);
                }

                $code = $cells['A'] ?? '';
                $description = $cells['B'] ?? '';
                if (!preg_match('/^\d+$/D', $code) || $description === '') {
                    continue;
                }

                $activities[] = $code . ' - ' . $description;
            }

            if ($activities === []) {
                throw new RuntimeException('El catálogo de actividades económicas está vacío.');
            }

            return $activities;
        } finally {
            $archive->close();
        }
    }
}