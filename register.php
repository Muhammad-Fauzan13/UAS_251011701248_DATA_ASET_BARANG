<?php
require_once __DIR__ . '/../controller/AuthController.php';
$auth = new AuthController();
$auth->handleRegister();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Registrasi Akun - Manajemen Aset</title>
    <style>
        body {
            font-family: 'Segoe UI', Arial, sans-serif; background: linear-gradient(135deg, #4e54c8, #8f94fb);
            display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0;
        }
        .register-container {
            background: #ffffff; width: 380px; padding: 40px 30px; border-radius: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.2); text-align: center; box-sizing: border-box;
        }
        .header-box {
            background: linear-gradient(to bottom, #5b58de, #804fb3); margin: -40px -30px 30px -30px; padding: 30px; border-radius: 20px 20px 0 0; color: white;
        }
        .header-box h2 { margin: 0; font-size: 24px; }
        .header-box p { margin: 5px 0 0 0; font-size: 13px; opacity: 0.8; }
        .form-group { text-align: left; margin-bottom: 15px; }
        .form-group label { font-size: 13px; color: #555; display: block; margin-bottom: 6px; }
        .form-group input {
            width: 100%; padding: 11px 12px; border: 1px solid #e0e0e0; border-radius: 8px; box-sizing: border-box; background: #f9f9f9;
        }
        .btn-register {
            width: 100%; padding: 12px; background: linear-gradient(135deg, #5b58de, #804fb3); color: white; border: none; border-radius: 8px; font-size: 15px; font-weight: bold; cursor: pointer; box-shadow: 0 4px 10px rgba(91, 88, 222, 0.3);
        }
        .footer-link { margin-top: 25px; font-size: 13px; color: #666; }
        .footer-link a { color: #5b58de; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>
    <div class="register-container">
        <div class="header-box">
            <h2>Registrasi Akun</h2>
            <p>Buat akun baru Manajemen Aset Barang</p>
        </div>
        <form method="POST">
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="nama_lengkap" placeholder="Masukkan nama lengkap" required>
            </div>
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" placeholder="Buat nama pengguna" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="••••••••" required>
            </div>
            <div class="form-group">
                <label>Konfirmasi Password</label>
                <input type="password" name="konfirmasi_password" placeholder="••••••••" required>
            </div>
            <button type="submit" name="register" class="btn-register">➕ Daftar Akun</button>
        </form>
        <div class="footer-link">
            Sudah punya akun? <a href="login.php">Login di sini</a>
        </div>
    </div>
</body>
</html>