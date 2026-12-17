<?php

namespace App\Libraries;

use Dompdf\Dompdf;
use Dompdf\Options;
use Shuchkin\SimpleXLSXGen;

class ExportService
{
    public function streamPdf(string $html, string $filename = 'document.pdf', string $paper = 'A4', string $orientation = 'portrait', bool $download = true)
    {
        $options = new Options();
        $options->set('isRemoteEnabled', false);
        $options->set('defaultFont', 'DejaVu Sans');

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html, 'UTF-8');
        $dompdf->setPaper($paper, $orientation);
        $dompdf->render();

        $output = $dompdf->output();
        $disposition = $download ? 'attachment' : 'inline';

        return service('response')
            ->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', $disposition . '; filename="' . $filename . '"')
            ->setBody($output);
    }

    public function streamExcel(array $rows, string $filename = 'report.xlsx')
    {
        $xlsx = SimpleXLSXGen::fromArray($rows);
        $tempFile = WRITEPATH . 'cache/' . uniqid('xlsx_', true) . '.xlsx';
        $xlsx->saveAs($tempFile);
        $content = file_get_contents($tempFile);
        @unlink($tempFile);

        return service('response')
            ->setHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setBody($content);
    }
}
