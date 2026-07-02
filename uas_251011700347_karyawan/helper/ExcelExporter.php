<?php
/**
 * Helper/ExcelExporter.php
 * Export data ke format Excel (.xls) menggunakan teknik native PHP
 * yaitu membangun tabel HTML lalu mengirimkannya dengan header Excel,
 * sehingga tidak memerlukan library/composer eksternal.
 */

class ExcelExporter
{
    private array $headers = [];
    private array $rows = [];
    private string $title = "";

    public function setTitle(string $title): void
    {
        $this->title = $title;
    }

    public function setHeaders(array $headers): void
    {
        $this->headers = $headers;
    }

    public function addRow(array $row): void
    {
        $this->rows[] = $row;
    }

    public function output(string $filename = "laporan.xls"): void
    {
        header('Content-Type: application/vnd.ms-excel; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Pragma: no-cache');
        header('Expires: 0');

        echo "\xEF\xBB\xBF"; // BOM agar karakter UTF-8 terbaca benar di Excel

        echo "<table border='1'>";
        echo "<tr><th colspan='" . count($this->headers) . "' style='font-size:14px;background:#4f46e5;color:#fff;'>"
            . htmlspecialchars($this->title) . "</th></tr>";

        echo "<tr>";
        foreach ($this->headers as $h) {
            echo "<th style='background:#e5e7eb;'>" . htmlspecialchars($h) . "</th>";
        }
        echo "</tr>";

        foreach ($this->rows as $row) {
            echo "<tr>";
            foreach ($row as $val) {
                echo "<td>" . htmlspecialchars((string)$val) . "</td>";
            }
            echo "</tr>";
        }

        echo "</table>";
        exit;
    }
}
