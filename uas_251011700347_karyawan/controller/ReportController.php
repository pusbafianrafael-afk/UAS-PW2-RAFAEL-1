<?php
/**
 * Controller/ReportController.php
 * Logika aplikasi untuk fitur Report Data (Export PDF & Excel).
 */

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../model/Model.php';
require_once __DIR__ . '/../model/Karyawan.php';
require_once __DIR__ . '/../helper/SimplePDF.php';
require_once __DIR__ . '/../helper/ExcelExporter.php';

class ReportController
{
    private Karyawan $karyawanModel;

    public function __construct()
    {
        $this->karyawanModel = new Karyawan();
    }

    private function getData(string $status): array
    {
        return $this->karyawanModel->filterByStatus($status);
    }

    // Cetak laporan dalam format PDF
    public function exportPDF(string $status = 'Semua'): void
    {
        $data = $this->getData($status);

        $pdf = new SimplePDF();
        $pdf->setTitle("Laporan Data Karyawan" . ($status !== 'Semua' ? " - Status: {$status}" : ""));
        $pdf->setHeaders(
            ['ID', 'Nama Lengkap', 'Jabatan', 'Departemen', 'No. Telepon', 'Status'],
            [14, 26, 18, 18, 16, 12]
        );

        foreach ($data as $row) {
            $pdf->addRow([
                $row['id'],
                $row['nama_lengkap'],
                $row['jabatan'],
                $row['departemen'],
                $row['no_telepon'] ?? '-',
                $row['status'],
            ]);
        }

        $pdf->output('laporan_karyawan_' . date('Ymd_His') . '.pdf');
    }

    // Cetak laporan dalam format Excel
    public function exportExcel(string $status = 'Semua'): void
    {
        $data = $this->getData($status);

        $excel = new ExcelExporter();
        $excel->setTitle("Laporan Data Karyawan" . ($status !== 'Semua' ? " - Status: {$status}" : ""));
        $excel->setHeaders(['ID', 'Nama Lengkap', 'Jabatan', 'Departemen', 'Email', 'No. Telepon', 'Tanggal Masuk', 'Status']);

        foreach ($data as $row) {
            $excel->addRow([
                $row['id'],
                $row['nama_lengkap'],
                $row['jabatan'],
                $row['departemen'],
                $row['email'] ?? '-',
                $row['no_telepon'] ?? '-',
                $row['tanggal_masuk'] ?? '-',
                $row['status'],
            ]);
        }

        $excel->output('laporan_karyawan_' . date('Ymd_His') . '.xls');
    }
}
