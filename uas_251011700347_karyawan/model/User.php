<?php
/**
 * Model/User.php
 * Menangani proses registrasi & login user.
 * Extends Model -> Inheritance
 * Properti private + getter -> Enkapsulasi
 */

class User extends Model
{
    protected string $table = "users";

    // Properti private, tidak bisa diakses langsung dari luar class -> Enkapsulasi
    private ?int $id = null;
    private string $nim = "";
    private string $namaLengkap = "";
    private string $username = "";

    // Getter
    public function getId(): ?int { return $this->id; }
    public function getUsername(): string { return $this->username; }
    public function getNamaLengkap(): string { return $this->namaLengkap; }

    /**
     * Implementasi validate() dari abstract Model (Polimorfisme:
     * validasi User berbeda dengan validasi Karyawan)
     */
    public function validate(array $data): array
    {
        $errors = [];

        if (empty($data['nim']) || !preg_match('/^[0-9]{8,20}$/', $data['nim'])) {
            $errors[] = "NIM wajib diisi dan hanya berupa angka (8-20 digit).";
        }
        if (empty($data['nama_lengkap']) || strlen(trim($data['nama_lengkap'])) < 3) {
            $errors[] = "Nama lengkap wajib diisi minimal 3 karakter.";
        }
        if (empty($data['username']) || strlen(trim($data['username'])) < 4) {
            $errors[] = "Username wajib diisi minimal 4 karakter.";
        }
        if (empty($data['password']) || strlen($data['password']) < 6) {
            $errors[] = "Password wajib diisi minimal 6 karakter.";
        }
        if (($data['password'] ?? '') !== ($data['confirm_password'] ?? '')) {
            $errors[] = "Konfirmasi password tidak cocok.";
        }

        return $errors;
    }

    // Cek apakah username sudah terdaftar
    public function usernameExists(string $username): bool
    {
        $stmt = $this->db->prepare("SELECT id FROM users WHERE username = :username LIMIT 1");
        $stmt->execute(['username' => $username]);
        return (bool) $stmt->fetch();
    }

    // Registrasi user baru
    public function register(array $data): bool
    {
        $hashed = password_hash($data['password'], PASSWORD_BCRYPT);
        $stmt = $this->db->prepare(
            "INSERT INTO users (nim, nama_lengkap, username, password)
             VALUES (:nim, :nama_lengkap, :username, :password)"
        );
        return $stmt->execute([
            'nim'          => $data['nim'],
            'nama_lengkap' => $data['nama_lengkap'],
            'username'     => $data['username'],
            'password'     => $hashed,
        ]);
    }

    // Login: cek username & password, kembalikan data user jika cocok
    public function login(string $username, string $password): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE username = :username LIMIT 1");
        $stmt->execute(['username' => $username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $this->id          = $user['id'];
            $this->nim         = $user['nim'];
            $this->namaLengkap = $user['nama_lengkap'];
            $this->username    = $user['username'];
            return $user;
        }
        return null;
    }
}
