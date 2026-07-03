<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Menghubungkan ke AuthModel secara aman
require_once __DIR__ . '/../model/AuthModel.php';

class AuthController {
    private $model;

    public function __construct() {
        $this->model = new AuthModel();
    }

    public function handleRegister() {
        if (isset($_POST['register'])) {
            $nama = $_POST['nama_lengkap'];
            $username = $_POST['username'];
            $password = $_POST['password'];
            $konfirmasi = $_POST['konfirmasi_password'];

            if ($password !== $konfirmasi) {
                echo "<script>alert('Password tidak cocok!');</script>";
                return;
            }

            if ($this->model->register($nama, $username, $password)) {
                echo "<script>alert('Registrasi Berhasil! Silakan Login.'); window.location.href='login.php';</script>";
                exit;
            } else {
                echo "<script>alert('Registrasi Gagal!');</script>";
            }
        }
    }

    public function handleLogin() {
        if (isset($_POST['login'])) {
            $username = $_POST['username'];
            $password = $_POST['password'];

            $user = $this->model->login($username);
            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['login'] = true;
                $_SESSION['user'] = $user['nama_lengkap'];
                
                // PENGALIHAN AMAN: Karena login.php ada di folder 'view', cukup panggil dashboard.php
                header("Location: dashboard.php");
                exit;
            } else {
                echo "<script>alert('Username atau Password salah!');</script>";
            }
        }
    }

    public static function checkSession() {
        if (!isset($_SESSION['login'])) {
            header("Location: login.php");
            exit;
        }
    }
}
?>