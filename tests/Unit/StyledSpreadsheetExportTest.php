<?php

namespace Tests\Unit;

use App\Services\StyledSpreadsheetExport;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Tests\TestCase;
use ZipArchive;

class StyledSpreadsheetExportTest extends TestCase
{
    public function test_it_generates_a_styled_excel_workbook_with_safe_text_and_numeric_cells(): void
    {
        $response = app(StyledSpreadsheetExport::class)->download(
            'reporte_prueba.xlsx',
            'Reporte de prueba',
            ['Código', 'Monto', 'Contribuyente'],
            function (callable $appendRow): void {
                $appendRow(['TR-001', 1500.5, 'Empresa & Cía.']);
            },
            [2]
        );

        $this->assertInstanceOf(BinaryFileResponse::class, $response);
        $this->assertStringContainsString('reporte_prueba.xlsx', $response->headers->get('Content-Disposition'));
        $this->assertSame(
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            $response->headers->get('Content-Type')
        );

        $path = $response->getFile()->getPathname();
        $archive = new ZipArchive();

        try {
            $this->assertTrue($archive->open($path) === true);
            $worksheet = $archive->getFromName('xl/worksheets/sheet1.xml');
            $styles = $archive->getFromName('xl/styles.xml');
            $packageParts = [
                '[Content_Types].xml',
                '_rels/.rels',
                'xl/workbook.xml',
                'xl/_rels/workbook.xml.rels',
                'xl/styles.xml',
                'xl/worksheets/sheet1.xml',
            ];

            $this->assertIsString($worksheet);
            $this->assertIsString($styles);
            $this->assertStringContainsString('Reporte de prueba', $worksheet);
            $this->assertStringContainsString('Empresa &amp; Cía.', $worksheet);
            $this->assertStringContainsString('<v>1500.50</v>', $worksheet);
            $this->assertStringContainsString('autoFilter', $worksheet);
            $this->assertStringContainsString('state="frozen"', $worksheet);
            $this->assertStringContainsString('FF17365D', $styles);
            $this->assertStringContainsString('numFmtId="164"', $styles);

            foreach ($packageParts as $packagePart) {
                $contents = $archive->getFromName($packagePart);
                $this->assertIsString($contents, "Falta el componente {$packagePart} del libro.");
                $document = new \DOMDocument();
                $this->assertTrue($document->loadXML($contents), "El componente {$packagePart} no es XML válido.");
            }
        } finally {
            $archive->close();
            @unlink($path);
        }
    }
}