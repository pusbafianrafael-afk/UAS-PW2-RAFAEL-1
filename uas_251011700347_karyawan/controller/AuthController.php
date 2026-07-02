<?php
/**
 * Controller/AuthController.php
 * Logika aplikasi untuk Login, Registrasi, dan Session Management.
 */

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../model/Model.php';
require_once __DIR__ . '/../model/User.php';

class AuthController
{
    private User $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    // Proses registrasi akun baru
    public function register(array $post): array
    {
        $errors = $this->userModel->validate($post);

        if (empty($errors) && $this->userModel->usernameExists($post['username'])) {
            $errors[] = "Username sudah digunakan, silakan pilih username lain.";
        }

        if (!empty($errors)) {
            return ['success' => false, 'errors' => $errors];
        }

        $ok = $this->userModel->register($post);
        return $ok
            ? ['success' => true, 'errors' => []]
            : ['success' => false, 'errors' => ['Registrasi gagal, silakan coba lagi.']];
    }

    // Proses login + set session
    public function login(string $username, string $password): array
    {
        if (empty($username) || empty($password)) {
            return ['success' => false, 'message' => 'Username dan password wajib diisi.'];
        }

        $user = $this->userModel->login($username, $password);

        if ($user) {
            self::startSession();
            $_SESSION['user_id']       = $user['id'];
            $_SESSION['username']      = $user['username'];
            $_SESSION['nama_lengkap']  = $user['nama_lengkap'];
            $_SESSION['nim']           = $user['nim'];
            $_SESSION['login_time']    = time();
            return ['success' => true, 'message' => 'Login berhasil.'];
        }

        return ['success' => false, 'message' => 'Username atau password salah.'];
    }

    // Pastikan session dimulai
    public static function startSession(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    // Guard: halaman hanya bisa diakses jika sudah login
    public static function requireLogin(): void
    {
        self::startSession();
        if (empty($_SESSION['user_id'])) {
            header('Location: login.php');
            exit;
        }
    }

    // Logout dan hancurkan session
    public static function logout(): void
    {
        self::startSession();
        $_SESSION = [];
        session_destroy();
        header('Location: login.php');
        exit;
    }
}
