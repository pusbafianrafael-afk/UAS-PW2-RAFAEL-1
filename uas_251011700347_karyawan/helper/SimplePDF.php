<?php
/**
 * Helper/SimplePDF.php
 * Generator PDF sederhana yang ditulis native menggunakan struktur PDF
 * (tanpa library / composer eksternal) - sesuai ketentuan soal "PHP Native".
 *
 * Class ini cukup untuk mencetak laporan tabel sederhana (judul + tabel data).
 */

class SimplePDF
{
    private array $lines = [];
    private string $title = "";
    private array $headers = [];
    private array $colWidths = [];
    private array $rows = [];

    public function setTitle(string $title): void
    {
        $this->title = $title;
    }

    public function setHeaders(array $headers, array $colWidths): void
    {
        $this->headers = $headers;
        $this->colWidths = $colWidths;
    }

    public function addRow(array $row): void
    {
        $this->rows[] = $row;
    }

    // Escape karakter khusus PDF
    private function esc(string $text): string
    {
        return str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $text);
    }

    // Potong / pad text sesuai lebar kolom agar rapi (font monospace Courier)
    private function fitColumn(string $text, int $width): string
    {
        $text = (string) $text;
        if (strlen($text) > $width) {
            return substr($text, 0, $width - 1) . '.';
        }
        return str_pad($text, $width);
    }

    private function buildContentStream(): string
    {
        $y = 780;
        $stream = "BT /F1 14 Tf 40 " . $y . " Td (" . $this->esc($this->title) . ") Tj ET\n";
        $y -= 20;
        $stream .= "BT /F1 9 Tf 40 " . $y . " Td (Dicetak: " . date('d-m-Y H:i') . ") Tj ET\n";
        $y -= 25;

        // Garis header
        $stream .= "0.6 0.6 0.6 RG 40 " . ($y + 12) . " m 555 " . ($y + 12) . " l S\n";

        // Header kolom
        $headerLine = "";
        foreach ($this->headers as $i => $h) {
            $headerLine .= $this->fitColumn($h, $this->colWidths[$i]);
        }
        $stream .= "BT /F2 8 Tf 40 " . $y . " Td (" . $this->esc($headerLine) . ") Tj ET\n";
        $y -= 8;
        $stream .= "0.6 0.6 0.6 RG 40 " . $y . " m 555 " . $y . " l S\n";
        $y -= 14;

        // Isi baris data
        foreach ($this->rows as $row) {
            if ($y < 50) break; // batas satu halaman sederhana
            $line = "";
            foreach ($row as $i => $val) {
                $line .= $this->fitColumn((string)$val, $this->colWidths[$i] ?? 15);
            }
            $stream .= "BT /F3 8 Tf 40 " . $y . " Td (" . $this->esc($line) . ") Tj ET\n";
            $y -= 14;
        }

        return $stream;
    }

    // Generate output binary PDF dan langsung dikirim ke browser
    public function output(string $filename = "laporan.pdf"): void
    {
        $content = $this->buildContentStream();

        $objects = [];
        $objects[1] = "<< /Type /Catalog /Pages 2 0 R >>";
        $objects[2] = "<< /Type /Pages /Kids [3 0 R] /Count 1 >>";
        $objects[3] = "<< /Type /Page /Parent 2 0 R /Resources << /Font << /F1 5 0 R /F2 6 0 R /F3 7 0 R >> >> /MediaBox [0 0 595 842] /Contents 4 0 R >>";
        $objects[4] = "<< /Length " . strlen($content) . " >>\nstream\n" . $content . "endstream";
        $objects[5] = "<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold >>";
        $objects[6] = "<< /Type /Font /Subtype /Type1 /BaseFont /Courier-Bold >>";
        $objects[7] = "<< /Type /Font /Subtype /Type1 /BaseFont /Courier >>";

        $pdf = "%PDF-1.4\n";
        $offsets = [];
        foreach ($objects as $num => $body) {
            $offsets[$num] = strlen($pdf);
            $pdf .= "{$num} 0 obj\n{$body}\nendobj\n";
        }

        $xrefStart = strlen($pdf);
        $count = count($objects) + 1;
        $pdf .= "xref\n0 {$count}\n0000000000 65535 f \n";
        for ($i = 1; $i <= count($objects); $i++) {
            $pdf .= str_pad($offsets[$i], 10, "0", STR_PAD_LEFT) . " 00000 n \n";
        }
        $pdf .= "trailer\n<< /Size {$count} /Root 1 0 R >>\nstartxref\n{$xrefStart}\n%%EOF";

        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Content-Length: ' . strlen($pdf));
        echo $pdf;
        exit;
    }
}
