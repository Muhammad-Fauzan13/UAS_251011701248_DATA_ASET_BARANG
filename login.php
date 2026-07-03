<?php
require_once __DIR__ . '/../controller/AuthController.php';
$auth = new AuthController();
$auth->handleLogin();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - Manajemen Aset Barang</title>
    <style>
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: linear-gradient(135deg, #4e54c8, #8f94fb);
            display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0;
        }
        .login-container {
            background: #ffffff; width: 360px; padding: 40px 30px; border-radius: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.2); text-align: center;
        }
        .header-box {
            background: linear-gradient(to bottom, #5b58de, #804fb3); margin: -40px -30px 30px -30px; padding: 30px; border-radius: 20px 20px 0 0; color: white;
        }
        .header-box h2 { margin: 0; font-size: 22px; }
        .header-box p { margin: 5px 0 0 0; font-size: 13px; opacity: 0.8; }
        .form-group { text-align: left; margin-bottom: 20px; }
        .form-group label { font-size: 13px; color: #555; display: block; margin-bottom: 6px; }
        .form-group input {
            width: 100%; padding: 11px; border: 1px solid #e0e0e0; border-radius: 8px; box-sizing: border-box; background: #f9f9f9;
        }
        .btn-login {
            width: 100%; padding: 12px; background: linear-gradient(135deg, #5b58de, #804fb3); color: white; border: none; border-radius: 8px; font-size: 15px; font-weight: bold; cursor: pointer; box-shadow: 0 4px 10px rgba(91, 88, 222, 0.3);
        }
        .footer-link { margin-top: 25px; font-size: 13px; color: #666; }
        .footer-link a { color: #5b58de; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="header-box">
            <h2>Manajemen Aset</h2>
            <p>Silakan login untuk melanjutkan</p>
        </div>
        <form method="POST">
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" placeholder="Masukkan username" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="••••••••" required>
            </div>
            <button type="submit" name="login" class="btn-login">➜ Login</button>
        </form>
        <div class="footer-link">
            Belum punya akun? <a href="register.php">Registrasi</a>
        </div>
    </div>
</body>
</html>