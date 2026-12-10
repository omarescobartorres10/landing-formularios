<?php

namespace App\Services;

use RuntimeException;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Throwable;
use XMLWriter;
use ZipArchive;

class StyledSpreadsheetExport
{
    public function download(
        string $filename,
        string $title,
        array $headings,
        callable $writeRows,
        array $numericColumns = []
    ): BinaryFileResponse {
        if ($headings === []) {
            throw new RuntimeException('La hoja de cálculo debe tener al menos una columna.');
        }

        $xlsxPath = tempnam(sys_get_temp_dir(), 'reporte_');
        if ($xlsxPath === false) {
            throw new RuntimeException('No se pudo preparar el archivo de exportación.');
        }

        $sheetPath = tempnam(sys_get_temp_dir(), 'hoja_');
        if ($sheetPath === false) {
            @unlink($xlsxPath);
            throw new RuntimeException('No se pudo preparar el archivo de exportación.');
        }

        try {
            $this->writeSheet($sheetPath, $title, $headings, $writeRows, $numericColumns);
            $this->createWorkbook($xlsxPath, $sheetPath);

            return response()->download($xlsxPath, $filename, [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            ])->deleteFileAfterSend(true);
        } catch (Throwable $exception) {
            @unlink($xlsxPath);
            throw $exception;
        } finally {
            @unlink($sheetPath);
        }
    }

    private function writeSheet(
        string $path,
        string $title,
        array $headings,
        callable $writeRows,
        array $numericColumns
    ): void {
        $columnCount = count($headings);
        $lastColumn = $this->columnLetter($columnCount);
        $numericColumns = array_fill_keys($numericColumns, true);
        $xml = new XMLWriter();
        $xml->openUri($path);
        $xml->startDocument('1.0', 'UTF-8');
        $xml->startElement('worksheet');
        $xml->writeAttribute('xmlns', 'http://schemas.openxmlformats.org/spreadsheetml/2006/main');
        $xml->writeAttribute('xmlns:r', 'http://schemas.openxmlformats.org/officeDocument/2006/relationships');

        $xml->startElement('sheetViews');
        $xml->startElement('sheetView');
        $xml->writeAttribute('workbookViewId', '0');
        $xml->startElement('pane');
        $xml->writeAttribute('ySplit', '4');
        $xml->writeAttribute('topLeftCell', 'A5');
        $xml->writeAttribute('activePane', 'bottomLeft');
        $xml->writeAttribute('state', 'frozen');
        $xml->endElement();
        $xml->startElement('selection');
        $xml->writeAttribute('pane', 'bottomLeft');
        $xml->writeAttribute('activeCell', 'A5');
        $xml->writeAttribute('sqref', 'A5');
        $xml->endElement();
        $xml->endElement();
        $xml->endElement();

        $xml->startElement('sheetFormatPr');
        $xml->writeAttribute('defaultRowHeight', '20');
        $xml->endElement();

        $xml->startElement('cols');
        foreach ($headings as $index => $heading) {
            $width = min(38, max(12, mb_strlen((string) $heading, 'UTF-8') + 4));
            $xml->startElement('col');
            $xml->writeAttribute('min', (string) ($index + 1));
            $xml->writeAttribute('max', (string) ($index + 1));
            $xml->writeAttribute('width', (string) $width);
            $xml->writeAttribute('customWidth', '1');
            $xml->endElement();
        }
        $xml->endElement();

        $xml->startElement('sheetData');
        $this->startRow($xml, 1, 34);
        $this->writeTextCell($xml, 'A1', $title, 1);
        $xml->endElement();
        $this->startRow($xml, 2, 22);
        $this->writeTextCell($xml, 'A2', 'Reporte generado el ' . now()->format('d/m/Y H:i'), 2);
        $xml->endElement();
        $xml->startElement('row');
        $xml->writeAttribute('r', '3');
        $xml->writeAttribute('ht', '8');
        $xml->writeAttribute('customHeight', '1');
        $xml->endElement();

        $this->startRow($xml, 4, 30);
        foreach ($headings as $index => $heading) {
            $this->writeTextCell($xml, $this->columnLetter($index + 1) . '4', (string) $heading, 3);
        }
        $xml->endElement();

        $rowNumber = 4;
        $appendRow = function (array $values) use ($xml, &$rowNumber, $columnCount, $numericColumns): void {
            $rowNumber++;
            $isAlternate = $rowNumber % 2 === 0;
            $this->startRow($xml, $rowNumber, 22);

            for ($columnIndex = 1; $columnIndex <= $columnCount; $columnIndex++) {
                $value = $values[$columnIndex - 1] ?? '';
                $isNumeric = isset($numericColumns[$columnIndex]) && is_numeric($value);
                $style = $isNumeric ? ($isAlternate ? 7 : 6) : ($isAlternate ? 5 : 4);
                $cell = $this->columnLetter($columnIndex) . $rowNumber;

                if ($isNumeric) {
                    $this->writeNumberCell($xml, $cell, (float) $value, $style);
                } else {
                    $this->writeTextCell($xml, $cell, (string) $value, $style);
                }
            }

            $xml->endElement();
        };

        $writeRows($appendRow);
        $xml->endElement();

        $xml->startElement('autoFilter');
        $xml->writeAttribute('ref', 'A4:' . $lastColumn . max(4, $rowNumber));
        $xml->endElement();
        $xml->startElement('mergeCells');
        $xml->writeAttribute('count', '2');
        foreach (['A1:' . $lastColumn . '1', 'A2:' . $lastColumn . '2'] as $range) {
            $xml->startElement('mergeCell');
            $xml->writeAttribute('ref', $range);
            $xml->endElement();
        }
        $xml->endElement();
        $xml->startElement('pageMargins');
        $xml->writeAttribute('left', '0.25');
        $xml->writeAttribute('right', '0.25');
        $xml->writeAttribute('top', '0.5');
        $xml->writeAttribute('bottom', '0.5');
        $xml->writeAttribute('header', '0.2');
        $xml->writeAttribute('footer', '0.2');
        $xml->endElement();
        $xml->startElement('pageSetup');
        $xml->writeAttribute('orientation', 'landscape');
        $xml->writeAttribute('fitToWidth', '1');
        $xml->writeAttribute('fitToHeight', '0');
        $xml->writeAttribute('paperSize', '9');
        $xml->endElement();
        $xml->endElement();
        $xml->endDocument();
        $xml->flush();
    }

    private function createWorkbook(string $xlsxPath, string $sheetPath): void
    {
        $archive = new ZipArchive();
        if ($archive->open($xlsxPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new RuntimeException('No se pudo crear el archivo Excel.');
        }

        $files = [
            '[Content_Types].xml' => <<<'XML'
<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types"><Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/><Default Extension="xml" ContentType="application/xml"/><Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/><Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/><Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/></Types>
XML,
            '_rels/.rels' => <<<'XML'
<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/></Relationships>
XML,
            'xl/workbook.xml' => <<<'XML'
<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships"><bookViews><workbookView/></bookViews><sheets><sheet name="Reporte" sheetId="1" r:id="rId1"/></sheets><calcPr calcId="191029"/></workbook>
XML,
            'xl/_rels/workbook.xml.rels' => <<<'XML'
<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/><Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/></Relationships>
XML,
            'xl/styles.xml' => <<<'XML'
<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"><numFmts count="1"><numFmt numFmtId="164" formatCode="$#,##0.00"/></numFmts><fonts count="3"><font><sz val="11"/><name val="Aptos"/><color rgb="FF243447"/></font><font><b/><sz val="11"/><name val="Aptos"/><color rgb="FFFFFFFF"/></font><font><b/><sz val="16"/><name val="Aptos Display"/><color rgb="FFFFFFFF"/></font></fonts><fills count="4"><fill><patternFill patternType="none"/></fill><fill><patternFill patternType="gray125"/></fill><fill><patternFill patternType="solid"><fgColor rgb="FF17365D"/><bgColor indexed="64"/></patternFill></fill><fill><patternFill patternType="solid"><fgColor rgb="FFF1F5F9"/><bgColor indexed="64"/></patternFill></fill></fills><borders count="2"><border><left/><right/><top/><bottom/><diagonal/></border><border><left/><right/><top/><bottom style="thin"><color rgb="FFD9E2EC"/></bottom><diagonal/></border></borders><cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs><cellXfs count="8"><xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0" applyAlignment="1"><alignment vertical="center"/></xf><xf numFmtId="0" fontId="2" fillId="2" borderId="0" xfId="0" applyFont="1" applyFill="1" applyAlignment="1"><alignment vertical="center"/></xf><xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0" applyAlignment="1"><alignment vertical="center"/></xf><xf numFmtId="0" fontId="1" fillId="2" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center" wrapText="1"/></xf><xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyBorder="1" applyAlignment="1"><alignment vertical="center" wrapText="1"/></xf><xf numFmtId="0" fontId="0" fillId="3" borderId="1" xfId="0" applyFill="1" applyBorder="1" applyAlignment="1"><alignment vertical="center" wrapText="1"/></xf><xf numFmtId="164" fontId="0" fillId="0" borderId="1" xfId="0" applyNumberFormat="1" applyBorder="1"/><xf numFmtId="164" fontId="0" fillId="3" borderId="1" xfId="0" applyNumberFormat="1" applyFill="1" applyBorder="1"/></cellXfs><cellStyles count="1"><cellStyle name="Normal" xfId="0" builtinId="0"/></cellStyles></styleSheet>
XML,
        ];

        foreach ($files as $name => $contents) {
            $archive->addFromString($name, $contents);
        }

        $archive->addFile($sheetPath, 'xl/worksheets/sheet1.xml');
        if (!$archive->close()) {
            throw new RuntimeException('No se pudo finalizar el archivo Excel.');
        }
    }

    private function startRow(XMLWriter $xml, int $rowNumber, int $height): void
    {
        $xml->startElement('row');
        $xml->writeAttribute('r', (string) $rowNumber);
        $xml->writeAttribute('ht', (string) $height);
        $xml->writeAttribute('customHeight', '1');
    }

    private function writeTextCell(XMLWriter $xml, string $reference, string $value, int $style): void
    {
        $xml->startElement('c');
        $xml->writeAttribute('r', $reference);
        $xml->writeAttribute('s', (string) $style);
        $xml->writeAttribute('t', 'inlineStr');
        $xml->startElement('is');
        $xml->startElement('t');
        $xml->writeAttribute('xml:space', 'preserve');
        $xml->text($value);
        $xml->endElement();
        $xml->endElement();
        $xml->endElement();
    }

    private function writeNumberCell(XMLWriter $xml, string $reference, float $value, int $style): void
    {
        $xml->startElement('c');
        $xml->writeAttribute('r', $reference);
        $xml->writeAttribute('s', (string) $style);
        $xml->writeElement('v', number_format($value, 2, '.', ''));
        $xml->endElement();
    }

    private function columnLetter(int $column): string
    {
        $letters = '';
        while ($column > 0) {
            $remainder = ($column - 1) % 26;
            $letters = chr(65 + $remainder) . $letters;
            $column = intdiv($column - 1, 26);
        }

        return $letters;
    }
}