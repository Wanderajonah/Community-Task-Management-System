<?php
declare(strict_types=1);

final class Exporter
{
    public static function csv(string $filename, array $rows): void
    {
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        $out = fopen('php://output', 'w');
        if ($rows) {
            fputcsv($out, array_keys($rows[0]));
            foreach ($rows as $row) {
                fputcsv($out, $row);
            }
        }
        fclose($out);
        exit;
    }

    public static function excel(string $filename, array $rows): void
    {
        if (class_exists('\PhpOffice\PhpSpreadsheet\Spreadsheet')) {
            $sheetClass = '\PhpOffice\PhpSpreadsheet\Spreadsheet';
            $writerClass = '\PhpOffice\PhpSpreadsheet\Writer\Xlsx';
            $spreadsheet = new $sheetClass();
            $sheet = $spreadsheet->getActiveSheet();
            if ($rows) {
                $sheet->fromArray(array_keys($rows[0]), null, 'A1');
                $sheet->fromArray(array_map('array_values', $rows), null, 'A2');
            }
            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment; filename="' . $filename . '"');
            (new $writerClass($spreadsheet))->save('php://output');
            exit;
        }
        self::csv(str_replace('.xlsx', '.csv', $filename), $rows);
    }

    public static function pdf(string $filename, string $html): void
    {
        if (class_exists('\Dompdf\Dompdf')) {
            $dompdfClass = '\Dompdf\Dompdf';
            $dompdf = new $dompdfClass();
            $dompdf->loadHtml($html);
            $dompdf->setPaper('A4');
            $dompdf->render();
            $dompdf->stream($filename);
            exit;
        }
        header('Content-Type: text/html');
        echo $html;
        exit;
    }
}
