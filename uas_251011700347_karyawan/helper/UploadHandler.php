<?php
/**
 * Helper/UploadHandler.php
 * Menangani validasi & proses upload file foto karyawan.
 */

class UploadHandler
{
    private array $allowedTypes = ['image/jpeg', 'image/png', 'image/jpg'];
    private int $maxSize = 2 * 1024 * 1024; // 2MB
    private string $uploadDir;

    public function __construct(string $uploadDir = __DIR__ . '/../uploads/')
    {
        $this->uploadDir = $uploadDir;
        if (!is_dir($this->uploadDir)) {
            mkdir($this->uploadDir, 0755, true);
        }
    }

    /**
     * Proses upload file.
     * Return array ['success' => bool, 'filename' => string|null, 'error' => string|null]
     */
    public function upload(array $file): array
    {
        // Tidak ada file diupload (opsional saat edit)
        if (!isset($file['error']) || $file['error'] === UPLOAD_ERR_NO_FILE) {
            return ['success' => true, 'filename' => null, 'error' => null];
        }

        if ($file['error'] !== UPLOAD_ERR_OK) {
            return ['success' => false, 'filename' => null, 'error' => 'Terjadi kesalahan saat upload file.'];
        }

        // Validasi tipe file (MIME check, bukan hanya ekstensi -> lebih aman)
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        if (!in_array($mime, $this->allowedTypes)) {
            return ['success' => false, 'filename' => null, 'error' => 'Format file harus JPG atau PNG.'];
        }

        // Validasi ukuran file
        if ($file['size'] > $this->maxSize) {
            return ['success' => false, 'filename' => null, 'error' => 'Ukuran file maksimal 2MB.'];
        }

        // Buat nama file unik agar tidak bentrok
        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $newName = 'foto_' . uniqid() . '_' . time() . '.' . $ext;
        $target = $this->uploadDir . $newName;

        if (move_uploaded_file($file['tmp_name'], $target)) {
            return ['success' => true, 'filename' => $newName, 'error' => null];
        }

        return ['success' => false, 'filename' => null, 'error' => 'Gagal menyimpan file ke server.'];
    }
}
