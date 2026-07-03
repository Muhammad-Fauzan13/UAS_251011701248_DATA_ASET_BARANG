<?php
require_once '../controller/AuthController.php';
require_once '../controller/AssetController.php';
AuthController::checkSession();

$assetCtrl = new AssetController();

// Mengambil data aset lama berdasarkan parameter ID di URL agar input terisi otomatis
if (isset($_GET['id'])) {
    $data = $assetCtrl->show($_GET['id']);
    if (!$data) {
        echo "<script>alert('Data tidak ditemukan!'); window.location.href='dashboard.php';</script>";
        exit;
    }
} else {
    header("Location: dashboard.php");
    exit;
}

// Menjalankan fungsi update ketika form disubmit
$assetCtrl->edit($_GET['id']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Aset - Manajemen Aset</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; margin: 0; background-color: #f4f6f9; display: flex; }
        .sidebar {
            width: 260px; background: linear-gradient(180deg, #5b58de, #804fb3); color: white; min-height: 100vh; padding: 20px 0; box-sizing: border-box;
        }
        .sidebar .brand { text-align: center; font-size: 20px; font-weight: bold; padding-bottom: 20px; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .sidebar a { display: block; color: rgba(255,255,255,0.8); padding: 12px 25px; text-decoration: none; font-size: 15px; }
        .sidebar a:hover { background: rgba(255,255,255,0.15); color: white; border-left: 4px solid #fff; }
        
        .main-content { flex: 1; padding: 30px; box-sizing: border-box; }
        .form-container { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 12px rgba(0,0,0,0.05); max-width: 600px; }
        .form-container h3 { margin-top: 0; color: #333; border-bottom: 2px solid #edf2f7; padding-bottom: 10px; }
        
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-size: 14px; color: #555; font-weight: 500; }
        .form-group input, .form-group select { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; font-size: 14px; }
        .form-group input[readonly] { background-color: #e9ecef; color: #495057; cursor: not-allowed; }
        
        .btn-group { margin-top: 20px; }
        .btn { padding: 10px 20px; font-weight: bold; border-radius: 6px; border: none; cursor: pointer; text-decoration: none; display: inline-block; }
        .btn-submit { background: linear-gradient(135deg, #5b58de, #804fb3); color: white; }
        .btn-cancel { background: #6c757d; color: white; margin-left: 10px; }
        .info-foto { font-size: 12px; color: #666; margin-top: 5px; }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="brand">Manajemen Aset</div>
        <a href="dashboard.php">⬜ Dashboard</a>
        <a href="tambah.php">➕ Tambah Aset</a>
        <a href="laporan.php">📄 Laporan</a>
        <a href="logout.php" style="margin-top: 50px; color: #ffbcbc;">🚪 Logout</a>
    </div>

    <div class="main-content">
        <div class="form-container">
            <h3>📝 Edit Data Aset Barang</h3>
            <form method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label>ID Aset / NIM (Tidak dapat diubah)</label>
                    <input type="text" name="id_aset" value="<?= $data['id']; ?>" readonly>
                </div>
                <div class="form-group">
                    <label>Nama Barang</label>
                    <input type="text" name="nama_barang" value="<?= htmlspecialchars($data['nama_barang']); ?>" required>
                </div>
                <div class="form-group">
                    <label>Kategori</label>
                    <select name="kategori">
                        <option value="Elektronik" <?= ($data['kategori'] == 'Elektronik') ? 'selected' : ''; ?>>Elektronik</option>
                        <option value="Mebel / Furnitur" <?= ($data['kategori'] == 'Mebel / Furnitur') ? 'selected' : ''; ?>>Mebel / Furnitur</option>
                        <option value="Perangkat Kantor" <?= ($data['kategori'] == 'Perangkat Kantor') ? 'selected' : ''; ?>>Perangkat Kantor</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Jumlah</label>
                    <input type="number" name="jumlah" value="<?= $data['jumlah']; ?>" min="1" required>
                </div>
                <div class="form-group">
                    <label>Status Kondisi</label>
                    <select name="status">
                        <option value="Bagus" <?= ($data['status'] == 'Bagus') ? 'selected' : ''; ?>>Bagus</option>
                        <option value="Rusak" <?= ($data['status'] == 'Rusak') ? 'selected' : ''; ?>>Rusak</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Ganti Foto Aset (Kosongkan jika tidak ingin diubah)</label>
                    <input type="file" name="foto">
                    <div class="info-foto">Foto saat ini: <b><?= $data['foto']; ?></b></div>
                </div>
                <div class="btn-group">
                    <button type="submit" name="update" class="btn btn-submit">Perbarui Data</button>
                    <a href="dashboard.php" class="btn btn-cancel">Batal</a>
                </div>
            </form>
        </div>
    </div>

</body>
</html>