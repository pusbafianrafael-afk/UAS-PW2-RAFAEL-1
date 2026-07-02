<?php
/**
 * Config/Database.php
 * Class untuk menangani koneksi ke database menggunakan PDO.
 * Menerapkan pola Singleton agar koneksi hanya dibuat sekali.
 *
 * Nama  : Rafael Muhamad Pusbafian
 * NIM   : 251011700347
 */

class Database
{
    // Properti koneksi bersifat private -> Enkapsulasi
    private static ?Database $instance = null;
    private PDO $connection;

    private string $host = "localhost";
    private string $dbname = "db_uas_karyawan";
    private string $user = "root";
    private string $pass = "";

    // Constructor dibuat private supaya object tidak bisa dibuat dari luar class (Singleton)
    private function __construct()
    {
        try {
            $dsn = "mysql:host={$this->host};dbname={$this->dbname};charset=utf8mb4";
            $this->connection = new PDO($dsn, $this->user, $this->pass, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
        } catch (PDOException $e) {
            die("Koneksi database gagal: " . $e->getMessage());
        }
    }

    // Method statis untuk mengambil instance koneksi (dipanggil dari Model)
    public static function getInstance(): Database
    {
        if (self::$instance === null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }

    public function getConnection(): PDO
    {
        return $this->connection;
    }
}
