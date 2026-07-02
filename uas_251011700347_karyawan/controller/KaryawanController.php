<?php
/**
 * Controller/KaryawanController.php
 * Logika aplikasi untuk fitur CRUD Data Karyawan & Searching.
 */

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../model/Model.php';
require_once __DIR__ . '/../model/Karyawan.php';
require_once __DIR__ . '/../helper/UploadHandler.php';

class KaryawanController
{
    private Karyawan $karyawanModel;
    private UploadHandler $uploadHandler;

    public function __construct()
    {
        $this->karyawanModel = new Karyawan();
        $this->uploadHandler = new UploadHandler();
    }

    // Ambil semua data / hasil pencarian
    public function index(string $keyword = ''): array
    {
        if (trim($keyword) !== '') {
            return $this->karyawanModel->search($keyword);
        }
        return $this->karyawanModel->all();
    }

    public function show(int $id): ?array
    {
        return $this->karyawanModel->find($id);
    }

    // Tambah data baru (termasuk upload foto)
    public function store(array $post, array $file): array
    {
        $errors = $this->karyawanModel->validate($post);

        $uploadResult = $this->uploadHandler->upload($file);
        if (!$uploadResult['success']) {
            $errors[] = $uploadResult['error'];
        }

        if (!empty($errors)) {
            return ['success' => false, 'errors' => $errors];
        }

        $post['id']   = $this->karyawanModel->nextId();
        $post['foto'] = $uploadResult['filename'];

        $ok = $this->karyawanModel->create($post);
        return $ok
            ? ['success' => true, 'errors' => []]
            : ['success' => false, 'errors' => ['Gagal menyimpan data karyawan.']];
    }

    // Update data karyawan yang sudah ada
    public function update(int $id, array $post, array $file): array
    {
        $errors = $this->karyawanModel->validate($post);

        $uploadResult = $this->uploadHandler->upload($file);
        if (!$uploadResult['success']) {
            $errors[] = $uploadResult['error'];
        }

        if (!empty($errors)) {
            return ['success' => false, 'errors' => $errors];
        }

        $post['foto'] = $uploadResult['filename']; // null jika tidak upload ulang

        $ok = $this->karyawanModel->update($id, $post);
        return $ok
            ? ['success' => true, 'errors' => []]
            : ['success' => false, 'errors' => ['Gagal memperbarui data karyawan.']];
    }

    public function destroy(int $id): bool
    {
        return $this->karyawanModel->delete($id);
    }
}
