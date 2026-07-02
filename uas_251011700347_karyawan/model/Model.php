<?php
/**
 * Model/Model.php
 * Abstract base class untuk seluruh Model.
 * Menerapkan konsep OOP: Abstraction & Inheritance.
 * Semua model (User, Karyawan) akan meng-extend class ini
 * sehingga mendapatkan koneksi database & fungsi dasar query.
 */

abstract class Model
{
    protected PDO $db;
    protected string $table; // wajib diisi oleh class turunan

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    // Method abstrak -> WAJIB diimplementasikan berbeda oleh setiap class anak (Polimorfisme)
    abstract public function validate(array $data): array;

    // Fungsi umum: ambil semua data
    public function all(string $orderBy = "id ASC"): array
    {
        $stmt = $this->db->query("SELECT * FROM {$this->table} ORDER BY {$orderBy}");
        return $stmt->fetchAll();
    }

    // Fungsi umum: ambil satu data berdasarkan id
    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE id = :id LIMIT 1");
        $stmt->execute(['id' => $id]);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    // Fungsi umum: hapus data berdasarkan id
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }
}
